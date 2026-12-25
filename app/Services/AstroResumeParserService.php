<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\TempBulkParsedResume;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use DateTime;

class AstroResumeParserService
{
    const BASE_URL = 'https://astro-buddy.in/django/api/resumes/';
    const API_KEY = 'WF-8FBQFQ0PEuHs9_IrTrLJIp0ZcvYgazloae1FiSod-W8';
    const FAILED_STATUS = 2;
    const SUCCESS_STATUS = 1;
    const PENDING_STATUS = 0;

    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => self::BASE_URL,
            'timeout'  => 60,
            'verify'   => false,
            'headers'  => [
                'x-api-key' => self::API_KEY,
            ],
        ]);
    }

    /**
     * Resolve absolute local path for a resume file with robust wildcard matching.
     */
    public static function resolveFilePath(string $filename, ?string $link = null): ?string
    {
        $cleanFilename = basename($filename);
        $linkBase = !empty($link) ? basename($link) : null;

        $checkNames = array_filter(array_unique([$linkBase, $cleanFilename]));
        $directories = [
            '/home/admin/web/white-force.com/public_html/plus/parser_resume/',
            '/home/admin/web/white-force.com/public_html/plus/src/public/parser_resume/',
            '/home/admin/web/white-force.com/public_html/plus/public/bulk_resume_to_parse/',
            '/home/admin/web/white-force.com/public_html/plus/storage/app/public/parser_resume/',
        ];

        foreach ($directories as $dir) {
            if (!is_dir($dir)) continue;

            foreach ($checkNames as $name) {
                if (file_exists($dir . $name)) {
                    return $dir . $name;
                }
                // Check wildcard matches like 1790595780_Naukri_...
                $matches = glob($dir . '*' . $name);
                if (!empty($matches) && file_exists($matches[0])) {
                    return $matches[0];
                }
                // Check stripped spaces
                $noSpaces = str_replace(' ', '', $name);
                $matchesNoSpaces = glob($dir . '*' . $noSpaces);
                if (!empty($matchesNoSpaces) && file_exists($matchesNoSpaces[0])) {
                    return $matchesNoSpaces[0];
                }
            }
        }

        return null;
    }

    /**
     * Upload an array of local file paths or uploaded files to the bulk parser API.
     */
    public function uploadResumes(array $files): ?array
    {
        if (empty($files)) {
            return null;
        }

        $multipart = [];
        foreach ($files as $file) {
            $rawPath = is_array($file) ? ($file['path'] ?? '') : $file;
            $fileName = is_array($file) ? ($file['name'] ?? basename($rawPath)) : basename($rawPath);

            $resolvedPath = file_exists($rawPath) ? $rawPath : self::resolveFilePath($fileName);

            if ($resolvedPath && file_exists($resolvedPath)) {
                $multipart[] = [
                    'name'     => 'files',
                    'contents' => fopen($resolvedPath, 'r'),
                    'filename' => $fileName,
                ];
            }
        }

        if (empty($multipart)) {
            Log::warning('AstroResumeParserService: No files found to upload in batch.');
            return null;
        }

        try {
            $response = $this->client->post('bulk-upload/', [
                'headers'   => [
                    'x-api-key' => self::API_KEY,
                ],
                'multipart' => $multipart,
            ]);

            $statusCode = $response->getStatusCode();
            $body = (string) $response->getBody();
            $data = json_decode($body, true);

            if (in_array($statusCode, [200, 201, 202]) && !empty($data['batch_id'])) {
                return $data;
            }

            Log::warning('AstroResumeParserService upload returned unexpected response', ['status' => $statusCode, 'body' => $body]);
            return null;
        } catch (\Exception $e) {
            Log::error('AstroResumeParserService upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Fetch status and parsed resume data for a given batch.
     */
    public function getBatchStatus(string $batchId): ?array
    {
        if (empty($batchId)) {
            return null;
        }

        try {
            $response = $this->client->get("batch/{$batchId}/status/", [
                'headers' => [
                    'x-api-key' => self::API_KEY,
                ],
            ]);
            $body = (string) $response->getBody();
            $data = json_decode($body, true);

            if ($response->getStatusCode() === 200 && !empty($data)) {
                return $data;
            }

            Log::warning('AstroResumeParserService batch status unexpected', ['batch_id' => $batchId, 'body' => $body]);
            return null;
        } catch (\Exception $e) {
            Log::error("AstroResumeParserService status check failed for batch {$batchId}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Parse one resume synchronously with the single-resume parser (same API as Create Candidate autofill).
     * Returns the parsed data array, or null when parsing failed.
     */
    public function parseSingle(string $filePath, string $fileName): ?array
    {
        try {
            $response = (new Client(['timeout' => 60]))->post(
                rtrim(config('services.resume_api.base'), '/') . '/parse/',
                [
                    'headers' => [
                        'accept' => 'application/json',
                        'x-api-key' => config('services.resume_api.key') ?: self::API_KEY,
                    ],
                    'multipart' => [[
                        'name' => 'file',
                        'contents' => fopen($filePath, 'r'),
                        'filename' => $fileName,
                    ]],
                ]
            );
            $body = json_decode((string) $response->getBody(), true);
            $data = $body['data'] ?? null;

            return is_array($data) && $data ? $data : null;
        } catch (\Throwable $e) {
            Log::error('AstroResumeParserService single parse failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Refresh an existing candidate from newly parsed resume data.
     * Only non-empty parsed values are written; name and mobile (the candidate's identity) are only filled when empty.
     *
     * @return string[] labels of the fields that changed
     */
    public function updateCandidateFromParsedData(Candidate $candidate, array $data): array
    {
        $clean = function ($value, int $max = 250) {
            if (is_array($value)) {
                $value = implode(', ', array_filter(array_map(fn ($v) => is_scalar($v) ? trim((string) $v) : null, $value)));
            }
            $value = trim(preg_replace('/\s+/', ' ', iconv('UTF-8', 'UTF-8//IGNORE', str_replace("\0", '', (string) $value))));
            return $value === '' ? null : mb_substr($value, 0, $max);
        };

        $changed = [];
        // Some columns (experience_details, education_details, background_report) were added on the server only
        $columns = array_flip(\Illuminate\Support\Facades\Schema::getColumnListing($candidate->getTable()));
        $set = function (string $column, $value, string $label, bool $onlyIfEmpty = false) use ($candidate, &$changed, $columns) {
            if (! isset($columns[$column]) || $value === null || $value === '' || ($onlyIfEmpty && ! empty($candidate->{$column}))) {
                return;
            }
            if ((string) $candidate->{$column} !== (string) $value) {
                $candidate->{$column} = $value;
                $changed[$label] = $label;
            }
        };

        $set('name', $clean($data['name'] ?? ($data['full_name'] ?? null)), 'Name', true);
        $phone = preg_replace('/\D/', '', (string) ($data['phone'] ?? ($data['mobile'] ?? '')));
        $set('mobile', strlen($phone) >= 10 ? substr($phone, -10) : null, 'Mobile', true);

        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $set('email', filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null, 'Email');

        $skills = $data['skills'] ?? ($data['key_skills'] ?? null);
        $set('skills', $clean($skills, 5000), 'Skills');

        $totalExp = $clean($data['total_experience'] ?? ($data['experience_years'] ?? null));
        $set('total_experience', $totalExp, 'Total experience');
        $set('experience', $totalExp, 'Total experience');

        $experience = array_values(array_filter(is_array($data['experience'] ?? null) ? $data['experience'] : [], 'is_array'));
        if ($experience) {
            $set('experience_details', json_encode($experience, JSON_UNESCAPED_UNICODE), 'Work history');
            $set('current_company', $clean($experience[0]['company'] ?? null), 'Current company');
            $set('current_title', $clean($experience[0]['title'] ?? null), 'Designation');
            $set('last_company', $clean($experience[1]['company'] ?? null), 'Last company');
        }
        $set('current_company', $clean($data['current_company'] ?? null), 'Current company');
        $set('current_title', $clean($data['current_title'] ?? ($data['designation'] ?? null)), 'Designation');

        $education = array_values(array_filter(is_array($data['education'] ?? null) ? $data['education'] : [], 'is_array'));
        if ($education) {
            $set('education_details', json_encode($education, JSON_UNESCAPED_UNICODE), 'Education');
            $set('highest_qualification', $clean($education[0]['degree'] ?? ($education[0]['qualification'] ?? null)), 'Qualification');
            if (preg_match('/\d{4}/', (string) ($education[0]['year'] ?? ($education[0]['end_year'] ?? '')), $m)) {
                $set('highest_qualification_year', $m[0], 'Qualification');
            }
        } else {
            $set('highest_qualification', $clean($data['highest_qualification'] ?? null), 'Qualification');
        }

        $set('date_of_birth', self::parseSafeDate($data['date_of_birth'] ?? ($data['dob'] ?? null)), 'Date of birth');
        $gender = strtolower((string) ($data['gender'] ?? ''));
        $set('gender', in_array($gender, ['male', 'female', 'other']) ? ucfirst($gender) : null, 'Gender');
        $set('marital_status', $clean($data['marital_status'] ?? null), 'Marital status');
        $set('languages', $clean($data['known_languages'] ?? ($data['languages'] ?? null)), 'Languages');

        $address = $data['candidate_address'] ?? ($data['address'] ?? null);
        if (is_string($address)) {
            $set('address', $clean($address, 1000), 'Address');
        }
        $location = $data['location'] ?? ($data['current_location'] ?? null);
        if (is_array($location)) {
            $set('city', $clean($location['city'] ?? null), 'City');
            $set('state', $clean($location['state'] ?? null), 'State');
            $set('country', $clean($location['country'] ?? null), 'Country');
        } elseif (is_string($location)) {
            $set('current_location', $clean($location), 'Current location');
        }
        $set('city', $clean($data['city'] ?? null), 'City');
        $set('state', $clean($data['state'] ?? null), 'State');
        $set('preferred_location', $clean($data['preferred_location'] ?? null), 'Preferred location');
        $set('pin_code', $clean($data['pincode_postal_code'] ?? ($data['pincode'] ?? null), 20), 'Pin code');
        $set('notice_period', $clean($data['notice_period'] ?? null), 'Notice period');
        $set('expected_salary', $clean($data['expected_salary'] ?? ($data['expected_ctc'] ?? null)), 'Expected salary');
        $set('background_report', $clean($data['summary'] ?? ($data['profile_summary'] ?? null), 5000), 'Profile summary');

        $candidate->resume_parser_json = json_encode($data, JSON_UNESCAPED_UNICODE);

        return array_values($changed);
    }

    /**
     * Helper to safely format a Date string into MySQL Y-m-d.
     */
    public static function parseSafeDate(?string $rawDate): ?string
    {
        if (empty($rawDate) || !is_string($rawDate)) {
            return null;
        }

        $clean = trim($rawDate);
        if ($clean === '' || strtolower($clean) === 'null' || strtolower($clean) === 'n/a') {
            return null;
        }

        $formats = [
            'Y-m-d', 'd/m/Y', 'd-m-Y', 'd.m.Y',
            'd/m/y', 'd-m-y', 'm/d/Y', 'd-M-Y',
            'd M Y', 'M Y', 'F Y', 'Y'
        ];

        foreach ($formats as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $clean);
            if ($dt && $dt->format($fmt) === $clean) {
                $year = (int)$dt->format('Y');
                if ($year >= 1940 && $year <= (int)date('Y')) {
                    return $dt->format('Y-m-d');
                }
            }
        }

        $ts = @strtotime($clean);
        if ($ts !== false && $ts > 0) {
            $year = (int)date('Y', $ts);
            if ($year >= 1940 && $year <= (int)date('Y')) {
                return date('Y-m-d', $ts);
            }
        }

        return null;
    }

    /**
     * Extract rich candidate details directly from PDF text via pdftotext binary and multi-format parsing.
     */
    public static function extractDeepFromPdf(string $filePath, string $fileName = ''): array
    {
        $data = [];
        if (!file_exists($filePath)) return $data;

        $escaped = escapeshellarg($filePath);
        $textLayout = (string) shell_exec("pdftotext -layout {$escaped} - 2>/dev/null");
        $textRaw = (string) shell_exec("pdftotext {$escaped} - 2>/dev/null");
        $combinedText = $textLayout . "\n---\n" . $textRaw;

        if (empty(trim($combinedText))) {
            $combinedText = (string) @file_get_contents($filePath);
        }

        if (empty(trim($combinedText))) return $data;

        // 1. Email extraction
        if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $combinedText, $m)) {
            $data['email'] = strtolower(trim($m[0]));
        }

        // 2. Phone / Mobile extraction
        if (preg_match('/(?:\+?91[\-\s]?)?[6-9]\d{9}/', preg_replace('/[^\d+]/', '', $combinedText), $m)) {
            $data['phone'] = trim($m[0]);
        }
        if (empty($data['phone'])) {
            if (preg_match('/(?:Mobile|Phone|Contact|Cell|Tel)[\s:]*([+\d\s\(\)-]{10,18})/i', $combinedText, $m)) {
                $cleaned = preg_replace('/[^\d]/', '', $m[1]);
                if (strlen($cleaned) >= 10) {
                    $data['phone'] = substr($cleaned, -10);
                }
            }
        }

        // 3. Name extraction
        if (preg_match('/Naukri_([a-zA-Z0-9_]+?)(?:\[|\.pdf)/i', $fileName, $m)) {
            $raw = str_replace('_', ' ', $m[1]);
            $raw = preg_replace('/([a-z])([A-Z])/', '$1 $2', $raw);
            $data['name'] = ucwords(strtolower(trim($raw)));
        } elseif (preg_match('/^\s*([a-zA-Z\s]{2,40})[_\-\s]*(?:resume|cv)?\.pdf/i', $fileName, $m)) {
            $raw = preg_replace('/([a-z])([A-Z])/', '$1 $2', str_replace(['_', '-'], ' ', $m[1]));
            if (!preg_match('/(resume|curriculum|biodata|profile)/i', $raw)) {
                $data['name'] = ucwords(strtolower(trim($raw)));
            }
        }
        if (empty($data['name'])) {
            $lines = array_filter(array_map('trim', explode("\n", $textLayout)));
            foreach ($lines as $line) {
                if (strlen($line) > 2 && strlen($line) < 40 && !preg_match('/(resume|curriculum|biodata|profile|page|email|phone|mobile|\+91|@|http|www|d\.?o\.?b|birth|career|objective|declaration|qualification|education|experience|address|street|nagar|road|puram|block|sector|flat|\d)/i', $line)) {
                    $cleanCandidateName = trim(preg_replace('/[^a-zA-Z\s.]/', '', $line));
                    $cleanCandidateName = trim(preg_replace('/\s+/', ' ', $cleanCandidateName));
                    if (strlen($cleanCandidateName) > 2 && count(explode(' ', $cleanCandidateName)) <= 4 && !preg_match('/^(d\.?o\.?b\.?|dob|date of birth|curriculum vitae)$/i', $cleanCandidateName)) {
                        $data['name'] = ucwords(strtolower($cleanCandidateName));
                        break;
                    }
                }
            }
        }

        // 4. Total Experience extraction
        if (preg_match('/\[(\d+)y[_\s]*(\d*)m?\]/i', $fileName, $m)) {
            $years = (int)$m[1];
            $months = isset($m[2]) && is_numeric($m[2]) ? (int)$m[2] : 0;
            $data['total_experience'] = round($years + ($months / 12), 1) . ' Years';
        } elseif (preg_match('/(?:Total\s*(?:work\s*)?experience|Experience|Work\s*Experience)[\s:\n]*(\d+)\s*(?:Years?|Yrs?)[\s\n]*(\d*)\s*(?:Months?|M)?/i', $combinedText, $m)) {
            $years = (int)$m[1];
            $months = isset($m[2]) && is_numeric($m[2]) ? (int)$m[2] : 0;
            $data['total_experience'] = round($years + ($months / 12), 1) . ' Years';
        } elseif (preg_match('/(\d+(?:\.\d+)?)\s*(?:years?|yrs?|yr)\s*(?:of)?\s*(?:experience|exp)/i', $combinedText, $m)) {
            $data['total_experience'] = (float)$m[1] . ' Years';
        }

        // 5. Designation / Title
        $linesL = array_filter(array_map('trim', explode("\n", $textLayout)));
        foreach (array_slice($linesL, 0, 15) as $l) {
            if (preg_match('/(Sales Officer|Executive|Manager|Engineer|Developer|Consultant|Specialist|Lead|Officer|Associate|Analyst|Designer|Accountant|Supervisor|Representative|Technician|Director|Head|Administrator|Coordinator)/i', $l) && strlen($l) < 50 && !preg_match('/(resume|page|email|@|\.com|\+91|\d{6})/i', $l)) {
                $data['current_title'] = ucwords(strtolower(trim($l)));
                break;
            }
        }
        if (empty($data['current_title'])) {
            if (preg_match('/(?:Designation|Role|Job\s*Title|Current\s*Position|Working\s*as)[\s:\-]+([^\n,]+)/i', $combinedText, $m)) {
                $data['current_title'] = trim(preg_replace('/^[0-9.\-\s]+/', '', $m[1]));
            }
        }

        // 6. Skills
        $foundSkills = [];
        if (preg_match('/(?:KEY\s*SKILLS|Skills|Technical\s*Skills|Core\s*Competencies|Skill\s*Set)[\s:\-]+([\s\S]*?)(?=(?:PERSONAL|WORK\s*EXPERIENCE|EXPERIENCE|EDUCATION|ACADEMIC|PROJECTS|CERTIFICATIONS|\n\s*\n\s*\n\s*\n))/i', $combinedText, $m)) {
            $skillBlock = trim($m[1]);
            $lines = preg_split('/[\n|•*]+|,\s*/', $skillBlock);
            foreach ($lines as $sk) {
                $skClean = trim(preg_replace('/^[0-9.\-\s]+/', '', $sk));
                if (strlen($skClean) >= 2 && strlen($skClean) < 45 && !preg_match('/(experience|years|education|project|summary|role|company|duration|responsibilities|information|personal)/i', $skClean)) {
                    $foundSkills[] = $skClean;
                }
            }
        }
        $skillKeywords = ['Java', 'Python', 'PHP', 'Laravel', 'React', 'Angular', 'Node.js', 'MySQL', 'SQL', 'MongoDB', 'AWS', 'Docker', 'Git', 'Sales', 'Marketing', 'B2B', 'B2C', 'Business Development', 'Management', 'Lead Generation', 'Client Acquisition', 'Customer Service', 'Excel', 'Tally', 'QuickBooks', 'Accounting', 'Communication', 'Team Management', 'Recruitment', 'HR', 'Operations', 'SEO', 'Data Analysis'];
        foreach ($skillKeywords as $skw) {
            if (preg_match('/\b' . preg_quote($skw, '/') . '\b/i', $combinedText) && !in_array($skw, $foundSkills)) {
                $foundSkills[] = $skw;
            }
        }
        if (!empty($foundSkills)) {
            $data['skills'] = array_values(array_unique($foundSkills));
        }

        // 7. Education
        $eduList = [];
        if (preg_match_all('/(B\.Tech|M\.Tech|B\.E|B\.Com|M\.Com|B\.Sc|M\.Sc|BBA|MBA|BCA|MCA|PGDM|Ph\.D|Diploma|XIIth|10th|12th|B\.A|M\.A|Bachelor|Master|Degree)/i', $combinedText, $degMatches, PREG_OFFSET_CAPTURE)) {
            foreach ($degMatches[0] as $match) {
                $deg = $match[0];
                $offset = $match[1];
                $context = substr($combinedText, max(0, $offset - 50), 120);
                $year = null;
                if (preg_match('/(19\d\d|20\d\d)/', $context, $ym)) {
                    $year = $ym[1];
                }
                $eduList[] = [
                    'degree' => strtoupper($deg),
                    'year'   => $year,
                ];
            }
        }
        if (!empty($eduList)) {
            $data['education'] = array_slice($eduList, 0, 3);
            $data['highest_qualification'] = $eduList[0]['degree'];
            $data['highest_qualification_year'] = $eduList[0]['year'] ?? null;
        }

        // 8. Work Experience & Company
        if (preg_match('/(?:WORK\s*EXPERIENCE|Professional\s*Experience|Experience)[\s:\-]+([\s\S]*?)(?=(?:EDUCATION|KEY\s*SKILLS|PERSONAL|ACADEMIC|DECLARATION|\n\s*\n\s*\n\s*\n))/i', $combinedText, $m)) {
            $expBlock = trim($m[1]);
            $lines = array_filter(array_map('trim', explode("\n", $expBlock)));
            $expItems = [];
            foreach ($lines as $el) {
                if (strlen($el) > 8 && strlen($el) < 100 && !preg_match('/(email|phone|mobile|www|http|@)/i', $el)) {
                    $expItems[] = ['description' => $el];
                }
            }
            if (!empty($expItems)) {
                $data['experience'] = array_slice($expItems, 0, 5);
            }
            if (preg_match('/(?:at|with|in|company|organization|employer)[\s:]+([A-Za-z0-9\s.,&-]{3,50})/i', $expBlock, $cm)) {
                $data['current_company'] = trim($cm[1]);
            }
        }

        // 9. Location / Cities
        $cityList = ['Mumbai', 'Delhi', 'Bangalore', 'Bengaluru', 'Hyderabad', 'Ahmedabad', 'Chennai', 'Kolkata', 'Surat', 'Pune', 'Jaipur', 'Lucknow', 'Kanpur', 'Nagpur', 'Indore', 'Thane', 'Bhopal', 'Visakhapatnam', 'Pimpri-Chinchwad', 'Patna', 'Vadodara', 'Ghaziabad', 'Ludhiana', 'Agra', 'Nashik', 'Faridabad', 'Meerut', 'Rajkot', 'Kalyan-Dombivli', 'Vasai-Virar', 'Varanasi', 'Srinagar', 'Aurangabad', 'Dhanbad', 'Amritsar', 'Navi Mumbai', 'Allahabad', 'Prayagraj', 'Ranchi', 'Howrah', 'Coimbatore', 'Jabalpur', 'Gwalior', 'Vijayawada', 'Jodhpur', 'Madurai', 'Raipur', 'Kota', 'Guwahati', 'Chandigarh', 'Noida', 'Gurgaon', 'Gurugram', 'Cochin', 'Kochi'];
        foreach ($cityList as $city) {
            if (preg_match('/\b' . preg_quote($city, '/') . '\b/i', $combinedText)) {
                $data['city'] = $city;
                $data['current_location'] = $city;
                break;
            }
        }

        // 10. Summary
        if (preg_match('/(?:Professional\s*Summary|Executive\s*Summary|Profile\s*Summary|About\s*Me|Career\s*Objective|Summary)[\s:\-]+([\s\S]*?)(?=(?:Skills|Experience|Education|Employment|Projects|\n\s*\n\s*\n))/i', $combinedText, $m)) {
            $data['summary'] = trim(preg_replace('/\s+/', ' ', substr($m[1], 0, 800)));
        }

        return $data;
    }

    /**
     * Ingest a single parsed resume entity into candidates and update temp_bulk_parsed_resume.
     */
        public function saveCandidateFromParsedData(array $resumeItem, ?TempBulkParsedResume $temp = null): ?int
    {
        $status = $resumeItem['status'] ?? '';
        $data = $resumeItem['data'] ?? [];
        $errorMessage = $resumeItem['error_message'] ?? '';
        $parseScore = $resumeItem['parse_score'] ?? null;

        if (!is_array($data)) {
            $data = [];
        }

        // Strip any null bytes recursively to protect Postgres/MySQL from 0x00 character errors
        $stripNullBytes = function ($v) use (&$stripNullBytes) {
            if (is_array($v)) {
                return array_map($stripNullBytes, $v);
            }
            if (is_string($v)) {
                return str_replace("\0", '', $v);
            }
            return $v;
        };
        $resumeItem = $stripNullBytes($resumeItem);
        $data = $stripNullBytes($data);

        // ALWAYS save full parser response into temp_bulk_parsed_resume
        if ($temp) {
            $resumeItem['data'] = $data;
            $temp->response = json_encode($resumeItem, JSON_UNESCAPED_UNICODE);
        }

        // 1. If Python Django parser returned duplicate (already verified against DB)
        if ($status === 'duplicate' || stripos($errorMessage, 'already') !== false) {
            $existingCandidate = null;
            $candidateMobile = $data['phone'] ?? ($data['mobile'] ?? ($data['contact_number'] ?? null));
            $candidateEmail = !empty($data['email']) ? strtolower(trim($data['email'])) : null;
            if (!empty($candidateMobile)) {
                $cleanMobile = preg_replace('/[^0-9]/', '', (string)$candidateMobile);
                $last10 = strlen($cleanMobile) >= 10 ? substr($cleanMobile, -10) : $cleanMobile;
                if (strlen($last10) === 10) {
                    $existingCandidate = Candidate::whereIn('mobile', [
                        $last10,
                        '91' . $last10,
                        '+91' . $last10,
                        '0' . $last10
                    ])->first();
                }
            }
            if (!$existingCandidate && !empty($candidateEmail) && filter_var($candidateEmail, FILTER_VALIDATE_EMAIL)) {
                $existingCandidate = Candidate::where('email', $candidateEmail)->first();
            }

            if ($existingCandidate && !empty($data)) {
                $existingCandidate->resume_parser_json = json_encode($data, JSON_UNESCAPED_UNICODE);
                if (empty($existingCandidate->resume_file) && $temp && !empty($temp->file_name)) {
                    $existingCandidate->resume_file = $temp->file_name;
                }
                $existingCandidate->save();
            }

            if ($temp) {
                $temp->status = 1; // Mark as success/processed
                $temp->candidate_id = $existingCandidate ? $existingCandidate->id : null;
                $temp->error_message = 'Already Added Candidate';
                $temp->save();
            }
            return $existingCandidate ? $existingCandidate->id : null;
        }

        // 2. If parsing failed
        if ($status !== 'done') {
            if ($temp) {
                $temp->status = self::FAILED_STATUS;
                $temp->error_message = !empty($errorMessage) ? $errorMessage : 'Parsing failed';
                $temp->save();
            }
            return null;
        }

        // 3. Status is 'done' -> This is a verified new candidate parsed by Python LLM
        if ($temp) {
            $resumeItem['data'] = $data;
            $temp->response = json_encode($resumeItem, JSON_UNESCAPED_UNICODE);
        }

        $candidateName = $data['name'] ?? ($data['full_name'] ?? null);
        $candidateEmail = !empty($data['email']) ? strtolower(trim($data['email'])) : null;
        $candidateMobile = $data['phone'] ?? ($data['mobile'] ?? ($data['contact_number'] ?? null));

        if (empty($candidateName) && empty($candidateEmail) && empty($candidateMobile)) {
            if ($temp) {
                $temp->status = self::FAILED_STATUS;
                $temp->error_message = !empty($errorMessage) ? $errorMessage : 'Could not extract valid candidate details from resume';
                $temp->save();
            }
            return null;
        }

        // Clean UTF-8 helper to prevent MySQL 1366 / 22007 errors safely without null byte regex error
        $cleanUtf8 = function ($str) {
            if (empty($str)) return null;
            if (is_array($str)) {
                return array_map(function ($item) {
                    return is_scalar($item) ? iconv('UTF-8', 'UTF-8//IGNORE', str_replace("\0", '', (string)$item)) : $item;
                }, $str);
            }
            $str = str_replace("\0", '', (string)$str);
            $str = iconv('UTF-8', 'UTF-8//IGNORE', $str);
            return trim(preg_replace('/\\s+/', ' ', $str));
        };

        // Fallback: If candidateName is empty, extract from Naukri filename
        if (empty($candidateName) && $temp && !empty($temp->file_name)) {
            if (preg_match('/Naukri_([a-zA-Z0-9_]+?)(?:\[|\.pdf)/i', $temp->file_name, $m)) {
                $raw = str_replace('_', ' ', $m[1]);
                $candidateName = ucwords(strtolower(trim(preg_replace('/([a-z])([A-Z])/', '$1 $2', $raw))));
            }
        }

        // 4. DUPLICATE CHECK IN LARAVEL (Fast Indexed O(1) Check against Candidates table)
        $existingCandidate = null;
        if (!empty($candidateMobile)) {
            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$candidateMobile);
            $last10 = strlen($cleanMobile) >= 10 ? substr($cleanMobile, -10) : $cleanMobile;
            if (strlen($last10) === 10) {
                $existingCandidate = Candidate::whereIn('mobile', [
                    $last10,
                    '91' . $last10,
                    '+91' . $last10,
                    '0' . $last10
                ])->first();
            }
        }

        if (!$existingCandidate && !empty($candidateEmail) && filter_var($candidateEmail, FILTER_VALIDATE_EMAIL)) {
            $existingCandidate = Candidate::where('email', $candidateEmail)->first();
        }

        if ($existingCandidate) {
            if ($temp) {
                $temp->candidate_id = $existingCandidate->id;
                $temp->error_message = 'Already Added Candidate';
                $temp->status = 1;
                $temp->save();
            }

            if (!empty($data)) {
                $existingCandidate->resume_parser_json = json_encode($data, JSON_UNESCAPED_UNICODE);
            }
            if (empty($existingCandidate->resume_file) && $temp && !empty($temp->file_name)) {
                $existingCandidate->resume_file = $temp->file_name;
            }
            $existingCandidate->save();

            return $existingCandidate->id;
        }

        // Create new candidate directly (Zero full-table scans, pure O(1) insert)
        $candidate = new Candidate();
        $candidate->added_from = 'parser';
        $candidate->is_active = 1;
        $candidate->software_category = 'candidates-master';
        $candidate->created_by = $temp ? ($temp->uploaded_by ?: (Auth::id() ?: 1)) : (Auth::id() ?: 1);

        try {
            if (!empty($candidateName)) {
                $candidate->name = $cleanUtf8(substr($candidateName, 0, 250));
            }
            if (!empty($candidateEmail)) {
                $candidate->email = $cleanUtf8(substr($candidateEmail, 0, 250));
            }
            if (!empty($candidateMobile)) {
                $candidate->mobile = $cleanUtf8(substr($candidateMobile, 0, 250));
            }

            // Date of birth
            $dob = $data['date_of_birth'] ?? ($data['dob'] ?? ($data['birth_date'] ?? null));
            $parsedDob = self::parseSafeDate($dob);
            if ($parsedDob) {
                $candidate->date_of_birth = $parsedDob;
            }

            // Gender
            $gender = $data['gender'] ?? null;
            if (!empty($gender) && in_array(strtolower($gender), ['male', 'female', 'other'])) {
                $candidate->gender = ucfirst(strtolower($gender));
            }

            // Marital status
            $marital = $data['marital_status'] ?? null;
            if (!empty($marital)) {
                $candidate->marital_status = $cleanUtf8(substr($marital, 0, 250));
            }

            // Languages
            $langs = $data['known_languages'] ?? ($data['languages_known'] ?? ($data['languages'] ?? ($data['language'] ?? null)));
            if (!empty($langs)) {
                $langStr = is_array($langs) ? implode(', ', $langs) : $langs;
                $candidate->languages = $cleanUtf8(substr($langStr, 0, 250));
            }

            // Location & Address
            $candAddr = $data['candidate_address'] ?? null;
            $loc = $data['location'] ?? ($data['current_location'] ?? ($data['address'] ?? null));
            if (!empty($candAddr)) {
                $candidate->address = $cleanUtf8($candAddr);
            } elseif (is_string($loc)) {
                $candidate->address = $cleanUtf8($loc);
                $candidate->current_location = $cleanUtf8(substr($loc, 0, 250));
            } elseif (is_array($loc)) {
                $candidate->address = $cleanUtf8($loc['address'] ?? (($loc['city'] ?? '') . (!empty($loc['state']) ? ', ' . $loc['state'] : '')));
                if (!empty($loc['city'])) $candidate->city = $cleanUtf8(substr($loc['city'], 0, 250));
                if (!empty($loc['state'])) $candidate->state = $cleanUtf8(substr($loc['state'], 0, 250));
                if (!empty($loc['country'])) $candidate->country = $cleanUtf8(substr($loc['country'], 0, 250));
                if (!empty($loc['postal_code']) || !empty($loc['pincode'])) {
                    $candidate->pin_code = $cleanUtf8(substr((string)($loc['postal_code'] ?? $loc['pincode']), 0, 20));
                }
            }

            if (!empty($data['city']) && empty($candidate->city)) $candidate->city = $cleanUtf8(substr($data['city'], 0, 250));
            if (!empty($data['state']) && empty($candidate->state)) $candidate->state = $cleanUtf8(substr($data['state'], 0, 250));
            if (!empty($data['country']) && empty($candidate->country)) $candidate->country = $cleanUtf8(substr($data['country'], 0, 250));
            $pincode = $data['pincode_postal_code'] ?? ($data['pincode'] ?? ($data['postal_code'] ?? null));
            if (!empty($pincode) && empty($candidate->pin_code)) {
                $candidate->pin_code = $cleanUtf8(substr((string)$pincode, 0, 20));
            }

            // Skills
            if (!empty($data['skills'])) {
                $skStr = is_array($data['skills']) ? implode(', ', $data['skills']) : $data['skills'];
                $candidate->skills = $cleanUtf8($skStr);
            } elseif (!empty($data['key_skills'])) {
                $skStr = is_array($data['key_skills']) ? implode(', ', $data['key_skills']) : $data['key_skills'];
                $candidate->skills = $cleanUtf8($skStr);
            }

            // Experience
            $totalExp = $data['total_experience'] ?? ($data['experience_years'] ?? null);
            if (!empty($totalExp)) {
                $candidate->total_experience = substr((string)$totalExp, 0, 250);
                $candidate->experience = substr((string)$totalExp, 0, 250);
            }

            // Experience details & company/title
            if (!empty($data['experience']) && is_array($data['experience'])) {
                $candidate->experience_details = json_encode($data['experience'], JSON_UNESCAPED_UNICODE);
                $firstExp = $data['experience'][0] ?? [];
                if (!empty($firstExp['company'])) {
                    $candidate->current_company = $cleanUtf8(substr($firstExp['company'], 0, 250));
                }
                if (!empty($firstExp['title'])) {
                    $candidate->current_title = $cleanUtf8(substr($firstExp['title'], 0, 250));
                }
            }
            if (!empty($data['current_company']) && empty($candidate->current_company)) {
                $candidate->current_company = $cleanUtf8(substr($data['current_company'], 0, 250));
            }
            if (!empty($data['current_title']) && empty($candidate->current_title)) {
                $candidate->current_title = $cleanUtf8(substr($data['current_title'], 0, 250));
            } elseif (!empty($data['designation']) && empty($candidate->current_title)) {
                $candidate->current_title = $cleanUtf8(substr($data['designation'], 0, 250));
            }

            // Education details & highest qualification
            if (!empty($data['education']) && is_array($data['education'])) {
                $candidate->education_details = json_encode($data['education'], JSON_UNESCAPED_UNICODE);
                $firstEdu = $data['education'][0] ?? [];
                if (!empty($firstEdu['degree'])) {
                    $candidate->highest_qualification = $cleanUtf8(substr($firstEdu['degree'], 0, 250));
                }
                if (!empty($firstEdu['year'])) {
                    $candidate->highest_qualification_year = $cleanUtf8(substr((string)$firstEdu['year'], 0, 250));
                }
            } elseif (!empty($data['highest_qualification'])) {
                $candidate->highest_qualification = $cleanUtf8(substr($data['highest_qualification'], 0, 250));
                if (!empty($data['highest_qualification_year'])) {
                    $candidate->highest_qualification_year = $cleanUtf8(substr((string)$data['highest_qualification_year'], 0, 250));
                }
            }

            // Summary
            if (!empty($data['summary'])) {
                $candidate->background_report = $cleanUtf8($data['summary']);
            } elseif (!empty($data['profile_summary'])) {
                $candidate->background_report = $cleanUtf8($data['profile_summary']);
            }

            // Full parsed json
            $candidate->resume_parser_json = json_encode($data, JSON_UNESCAPED_UNICODE);

            // Resume file
            if ($temp && !empty($temp->file_name)) {
                $candidate->resume_file = $temp->file_name;
            } elseif ($temp && !empty($temp->link)) {
                $candidate->resume_file = basename($temp->link);
            } elseif (!empty($resumeItem['file'])) {
                $candidate->resume_file = basename($resumeItem['file']);
            }

            $candidate->save();

            // Calculate percentage
            $percentage = is_numeric($parseScore) ? round($parseScore) : (function_exists('calculateCandidateDataPercentage') ? calculateCandidateDataPercentage($candidate->id) : 85);
            $candidate->parser_data_percentage = $percentage;
            $candidate->save();

            if ($temp) {
                $temp->status = self::SUCCESS_STATUS;
                $temp->candidate_id = $candidate->id;
                $temp->parser_data_percentage = $percentage;
                $temp->error_message = null;
                $temp->save();
            }

            return $candidate->id;
        } catch (\Exception $e) {
            Log::error('Error saving candidate from parsed data: ' . $e->getMessage());
            if ($temp) {
                $temp->status = self::FAILED_STATUS;
                $temp->error_message = 'Database error: ' . $e->getMessage();
                $temp->save();
            }
            return null;
        }
    }
}
