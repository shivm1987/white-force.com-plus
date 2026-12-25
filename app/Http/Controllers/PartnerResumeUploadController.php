<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnerResumeUploadController extends Controller
{
    // Resume yahan save hoga: S3 -> candidate_resume/  (candidates.resume_file me sirf file ka naam)
    private const RESUME_DISK = 's3';
    private const RESUME_DIR  = 'candidate_resume';

    private const SOURCES = ['Naukri', 'Apna', 'Shine', 'Other'];

    // parser_data_percentage inhi fields par nikalta hai (extension wale function jaisa)
    private const PERCENT_FIELDS = [
        'name',
        'email',
        'mobile',
        'preferred_location',
        'current_location',
        'expected_salary',
        'date_of_birth',
        'gender',
        'marital_status',
        'total_experience',
        'current_title',
        'skills',
        'current_salary',
        'highest_qualification',
        'highest_qualification_year',
        'current_company',
        'notice_period',
    ];

    // Page par "View details" me dikhne wali fields
    private const SHOW_FIELDS = [
        'name',
        'mobile',
        'email',
        'date_of_birth',
        'gender',
        'marital_status',
        'languages',
        'current_title',
        'current_company',
        'last_company',
        'total_experience',
        'total_relevent_experience',
        'industry',
        'notice_period',
        'current_salary',
        'expected_salary',
        'last_ctc',
        'skills',
        'highest_qualification',
        'highest_qualification_year',
        'current_location',
        'preferred_location',
        'city',
        'state',
        'country',
        'pin_code',
        'address',
    ];

    private const STATES = [
        'Andhra Pradesh',
        'Arunachal Pradesh',
        'Assam',
        'Bihar',
        'Chhattisgarh',
        'Goa',
        'Gujarat',
        'Haryana',
        'Himachal Pradesh',
        'Jharkhand',
        'Karnataka',
        'Kerala',
        'Madhya Pradesh',
        'Maharashtra',
        'Manipur',
        'Meghalaya',
        'Mizoram',
        'Nagaland',
        'Odisha',
        'Punjab',
        'Rajasthan',
        'Sikkim',
        'Tamil Nadu',
        'Telangana',
        'Tripura',
        'Uttar Pradesh',
        'Uttarakhand',
        'West Bengal',
        'Delhi',
        'Jammu and Kashmir',
        'Ladakh',
        'Puducherry',
        'Chandigarh',
    ];

    public function index()
    {
        return view('partner.pages.candidate.resume_upload');
    }

    /**
     * Ek resume: parse -> S3 -> candidates table.
     * Page kai files ko ek-ek karke isi route par bhejta hai.
     */
    public function store(Request $request)
    {
        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'source' => 'nullable|string|max:20',
            'mobile' => ['nullable', 'regex:/^[6-9]\d{9}$/'],
        ], [
            'resume.mimes' => 'Only PDF, DOC and DOCX files are allowed.',
            'resume.max'   => 'File size must be 10 MB or less.',
            'mobile.regex' => 'Enter a valid 10 digit mobile number.',
        ]);

        @set_time_limit(240);

        $file     = $request->file('resume');
        $original = $file->getClientOriginalName();
        $source   = $this->detectSource($request->input('source'), $original);

        try {
            $parsed = $this->parseResume($file);
        } catch (\Throwable $e) {
            Log::warning('Partner resume parse failed: ' . $e->getMessage(), ['file' => $original]);

            return $this->fail($e instanceof \RuntimeException && $e->getCode() === 1
                ? $e->getMessage()
                : 'Resume parser is not reachable right now. Please try again.');
        }

        $row = $this->mapToCandidate($parsed['data'], $original);
        if ($request->filled('mobile')) {
            $row['mobile'] = $request->input('mobile');
        }

        if (empty($row['mobile']) && empty($row['email'])) {
            return $this->fail('No mobile number or email found in this resume.', 'need_contact', $row['name'] ?? null);
        }

        // Ek hi candidate ke do resume saath me aaye to double insert na ho
        $lock = Cache::lock('partner_resume_' . md5($row['mobile'] ?? $row['email']), 60);

        try {
            $lock->block(30);

            return $this->saveCandidate($row, $file, $original, $source, $parsed);
        } catch (\Throwable $e) {
            Log::error('Partner resume save failed: ' . $e->getMessage(), ['file' => $original]);

            return $this->fail('Candidate could not be saved. Please check the log or try again.');
        } finally {
            optional($lock)->release();
        }
    }

    private function saveCandidate(array $row, $file, $original, $source, array $parsed)
    {
        $user     = Auth::user();
        $columns  = Schema::getColumnListing('candidates');
        $existing = $this->findExisting($row['mobile'] ?? null, $row['email'] ?? null, $user->software_category);

        // Dusri category ka candidate: na data dikhana hai, na change karna hai
        if ($existing && $existing->software_category !== $user->software_category) {
            return $this->fail('This candidate already exists in another category, so nothing was changed.', 'exists', $row['name'] ?? null);
        }

        if ($existing) {
            // Purana data safe rahega, sirf khaali fields bharengi
            $candidate = $existing;
            $row       = array_filter($row, function ($v, $k) use ($existing) {
                return in_array($existing->getRawOriginal($k), [null, '', '[]'], true);
            }, ARRAY_FILTER_USE_BOTH);
            // Jodi wali fields mix na hon (purani company + naye resume ka title)
            foreach ([['current_title', 'current_company', 'last_company'], ['city', 'state', 'country', 'pin_code'], ['highest_qualification', 'highest_qualification_year']] as $set) {
                foreach ($set as $f) {
                    if (trim((string) $existing->getRawOriginal($f)) !== '') {
                        $row = array_diff_key($row, array_flip($set));
                        break;
                    }
                }
            }
            $mode = 'updated';
        } else {
            $candidate = new Candidate();
            $row += [
                'name'                  => pathinfo($original, PATHINFO_FILENAME),
                'source'                => $source,
                'candidate_coming_from' => $source,
                'added_from'            => 'self',
                'is_active'             => 1,
                'created_by'            => $user->id,
                'software_category'     => $user->software_category,
            ];
            $mode = 'created';
        }

        if (!$existing || !$existing->resume_file) {
            $row['resume_file'] = $this->storeResume($file, $original, $source);
        }

        $row = array_intersect_key($row, array_flip($columns));
        $candidate->forceFill($row);

        $percentage = $this->filledPercentage($candidate);
        if (in_array('parser_data_percentage', $columns, true)) {
            $candidate->parser_data_percentage = $percentage;
        }
        $candidate->save();

        $fields = [];
        foreach (self::SHOW_FIELDS as $f) {
            $fields[$f] = (string) ($candidate->getAttributes()[$f] ?? '');
        }

        return response()->json([
            'status'       => true,
            'mode'         => $mode,
            'candidate_id' => $candidate->id,
            'source'       => $source,
            'percentage'   => $percentage,
            'needs_review' => $parsed['needs_review'],
            'new_fields'   => array_values(array_intersect(self::SHOW_FIELDS, array_keys($row))),
            'fields'       => $fields,
            'experience'   => json_decode((string) $candidate->getRawOriginal('experience_details'), true) ?: [],
            'education'    => json_decode((string) $candidate->getRawOriginal('education_details'), true) ?: [],
        ]);
    }

    // ------------------------------------------------------------------ parser

    private function parseResume($file)
    {
        // Same file dobara aaye (jaise mobile daal kar retry) to parser ko dobara call nahi
        $key = 'partner_resume_parse_' . sha1_file($file->getRealPath());
        if ($hit = Cache::get($key)) {
            return $hit;
        }

        $cfg = config('services.resume_parser');
        if (empty($cfg['url']) || empty($cfg['key'])) {
            throw new \RuntimeException('RESUME_PARSER_URL / RESUME_PARSER_KEY is missing in .env', 1);
        }

        $res = Http::timeout(120)
            ->withHeaders(['x-api-key' => $cfg['key']])
            ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
            ->post($cfg['url']);

        $json = $res->json();
        $json = is_array($json) ? $json : [];

        // Duplicate ya abhi processing: id se resume ka poora data mangwao
        $id = $json['id'] ?? $json['resume_id'] ?? $json['existing_id'] ?? $json['duplicate_of'] ?? null;
        if (empty($json['data']) && is_scalar($id) && $id) {
            $base = preg_replace('#parse/?$#', '', $cfg['url']);
            for ($i = 0; $i < 15; $i++) {
                $one = Http::timeout(30)->withHeaders(['x-api-key' => $cfg['key']])->get($base . $id . '/')->json();
                if (!empty($one['data']) || !in_array($one['status'] ?? '', ['queued', 'pending', 'processing'], true)) {
                    $json = is_array($one) && !empty($one['data']) ? $one : $json;
                    break;
                }
                sleep(2);
            }
        }

        if (empty($json['data']) || !is_array($json['data'])) {
            Log::warning('Partner resume parser response', ['status' => $res->status(), 'body' => Str::limit($res->body(), 500)]);
            $msg = $json['error_message'] ?? $json['message'] ?? $json['detail'] ?? $json['error'] ?? null;

            throw new \RuntimeException(is_string($msg) && $msg !== ''
                ? 'Parser: ' . Str::limit($msg, 150)
                : 'This resume could not be read (parser status ' . $res->status() . ').', 1);
        }

        $out = [
            'data'         => $json['data'],
            'needs_review' => !empty($json['needs_review']) || (isset($json['parse_score']) && $json['parse_score'] < 55),
        ];
        Cache::put($key, $out, now()->addHours(6));

        return $out;
    }

    // ------------------------------------------------------------------ mapping

    /** Parser response -> candidates columns */
    private function mapToCandidate(array $d, $original)
    {
        $exp = array_values(array_filter((array) ($d['experience'] ?? []), 'is_array'));
        $edu = array_values(array_filter((array) ($d['education'] ?? []), 'is_array'));

        $address  = $this->text($d['candidate_address'] ?? $d['address'] ?? null);
        $place    = $this->splitAddress($address);
        $location = $this->text($d['current_location'] ?? null) ?: ($place['city'] ?? $place['state'] ?? null);
        $pin      = $d['pincode_postal_code'] ?? '';
        if (!preg_match('/\b[1-9]\d{5}\b/', is_scalar($pin) ? (string) $pin : '', $m)) {
            preg_match('/\b[1-9]\d{5}\b/', (string) $address, $m);
        }

        // Experience list: raw keys + company_name/designation, taaki purane dono pages padh sakein
        $expList = [];
        foreach ($exp as $e) {
            $e['company_name'] = $this->text($e['company'] ?? $e['company_name'] ?? null);
            $e['designation']  = $this->text($e['title'] ?? $e['designation'] ?? null);
            if ($e['company_name'] || $e['designation']) {
                $expList[] = $e;
            }
        }
        $totalExp = $this->totalExperience($d, $expList, $original);
        $current  = $expList[0] ?? [];
        $last     = null;
        foreach (array_slice($expList, 1) as $e) {
            if ($e['company_name'] && strcasecmp($e['company_name'], (string) ($current['company_name'] ?? '')) !== 0) {
                $last = $e['company_name'];
                break;
            }
        }

        $top    = $this->highestEducation($edu);
        $years  = [];
        preg_match_all('/\b(?:19|20)\d{2}\b/', $this->text($top['year'] ?? $top['end_date'] ?? null) ?? '', $years);
        $skills = $this->listText($d['skills'] ?? null);
        $mail   = filter_var(strtolower(trim((string) $this->text($d['email'] ?? null))), FILTER_VALIDATE_EMAIL);

        $row = [
            'name'                       => $this->text($d['name'] ?? null),
            'mobile'                     => $this->mobile($d['phone'] ?? $d['mobile'] ?? null),
            'email'                      => $mail ?: null,
            'gender'                     => $this->pickWord($d['gender'] ?? null, ['female', 'male', 'other']),
            'marital_status'             => $this->pickWord($d['marital_status'] ?? null, ['unmarried', 'married', 'single', 'divorced', 'widowed']),
            'date_of_birth'              => $this->birthDate($d['date_of_birth'] ?? $d['dob'] ?? null),
            'languages'                  => $this->listText($d['known_languages'] ?? $d['languages'] ?? null),
            'address'                    => $address,
            'city'                       => $this->text($d['city'] ?? null) ?: ($place['city'] ?? null),
            'state'                      => $this->text($d['state'] ?? null) ?: ($place['state'] ?? null),
            'country'                    => $this->text($d['country'] ?? null) ?: (!empty($place['state']) ? 'India' : null),
            'pin_code'                   => $m[0] ?? null,
            'current_location'           => $location,
            'preferred_location'         => $this->listText($d['preferred_location'] ?? $d['preferred_locations'] ?? null),
            'experience'                 => ($expList || $totalExp) ? 'yes' : 'no',
            'total_experience'           => $totalExp,
            'total_relevent_experience'  => $this->text($d['relevant_experience'] ?? $d['total_relevant_experience'] ?? null),
            'current_title'              => ($current['designation'] ?? null) ?: $this->text($d['current_title'] ?? $d['designation'] ?? null),
            'current_company'            => ($current['company_name'] ?? null) ?: $this->text($d['current_company'] ?? null),
            'last_company'               => $last,
            'industry'                   => $this->text($d['industry'] ?? null),
            'notice_period'              => $this->text($d['notice_period'] ?? null),
            'current_salary'             => $this->text($d['current_salary'] ?? $d['current_ctc'] ?? null),
            'expected_salary'            => $this->text($d['expected_salary'] ?? $d['expected_ctc'] ?? null),
            'last_ctc'                   => $this->text($d['last_ctc'] ?? null),
            'highest_qualification'      => $this->text($top['degree'] ?? $top['qualification'] ?? null),
            'highest_qualification_year' => !empty($years[0]) ? end($years[0]) : null,
            'skills'                     => $skills,
            'background_report'          => 'positive', //$this->text($d['summary'] ?? null),
            'experience_details'         => $expList ? $this->json($expList) : null,
            'education_details'          => $edu ? $this->json($edu) : null,
        ];

        // varchar(255) columns me lambi value aane par insert fail na ho
        $long = ['address', 'skills', 'background_report', 'experience_details', 'education_details'];
        foreach ($row as $k => $v) {
            if (is_string($v) && !in_array($k, $long, true)) {
                $row[$k] = mb_substr($v, 0, 255);
            }
        }
        $row['resume_parser_json'] = $this->legacyJson($row, $d);

        return array_filter($row, function ($v) {
            return $v !== null && $v !== '';
        });
    }

    /** resume_parser_json: purana shape (Name/Email/Phone... arrays) + experience, education, skills */
    private function legacyJson(array $row, array $d)
    {
        $dob  = $row['date_of_birth'] ? Carbon::parse($row['date_of_birth']) : null;
        $wrap = function ($v) {
            return $v ? [$v] : [];
        };

        return $this->json([
            'Name'             => $wrap($row['name']),
            'Email'            => $wrap($row['email']),
            'Phone'            => $wrap($row['mobile']),
            'Address'          => $wrap($row['address']),
            'Gender'           => $wrap($row['gender']),
            'DOB'              => $dob ? [$dob->format('d-M-Y'), $dob->format('d-m-Y')] : [],
            'Skills'           => array_values(array_filter((array) ($d['skills'] ?? []), 'is_scalar')),
            'experience'       => json_decode((string) $row['experience_details'], true) ?: [],
            'education'        => json_decode((string) $row['education_details'], true) ?: [],
            'total_experience' => (string) $row['total_experience'],
        ]);
    }

    private function totalExperience(array $d, array $expList, $original)
    {
        $given = $this->text($d['total_experience'] ?? null);
        if ($given && !preg_match('/^(0+(\.0+)?|n\/?a|nil|none|fresher)\b/i', $given)) {
            return $given;
        }

        // Naukri ki file ka naam: Naukri_RajTomar[5y_0m].pdf
        if (preg_match('/\[(\d{1,2})y_(\d{1,2})m\]/i', $original, $m)) {
            return $this->monthsText($m[1] * 12 + $m[2]);
        }

        // Warna job ki dates se; ek hi samay ki do jobs do baar nahi ginti
        $busy = [];
        $now  = (int) date('Y') * 12 + (int) date('n') - 1;
        foreach ($expList as $e) {
            $range = $this->text($e['duration'] ?? null)
                ?: trim($this->text($e['start_date'] ?? null) . ' - ' . $this->text($e['end_date'] ?? null), ' -');
            [$from, $to] = $this->monthRange((string) $range, $now);
            if ($from === null || $from > $to || $to - $from > 600) {
                continue;
            }
            for ($i = $from; $i < max($to, $from + 1); $i++) {
                $busy[$i] = true;
            }
        }

        return $busy ? $this->monthsText(count($busy)) : null;
    }

    /** "Jan 2020 - Present", "06/2019 to 08/2021", "2018-2020" -> [start, end] months me */
    private function monthRange($text, $now)
    {
        $mon = 'jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec';
        preg_match_all(
            '/\b(' . $mon . ')[a-z]*\.?[\s,\'’\-]*((?:19|20)\d{2}|\d{2})\b|\b(0?[1-9]|1[0-2])[\/\-.]((?:19|20)\d{2})\b|\b((?:19|20)\d{2})\b|\b(present|current|currently|till|now|ongoing)\b/iu',
            $text,
            $all,
            PREG_SET_ORDER
        );

        $points = [];
        foreach ($all as $t) {
            if (!empty($t[1])) {
                $year     = strlen($t[2]) === 2 ? 2000 + $t[2] : (int) $t[2];
                $points[] = $year * 12 + intdiv(strpos($mon, strtolower($t[1])), 4);
            } elseif (!empty($t[3])) {
                $points[] = $t[4] * 12 + $t[3] - 1;
            } elseif (!empty($t[5])) {
                $points[] = $t[5] * 12;
            } else {
                $points[] = $now;
            }
        }

        return count($points) >= 2 ? [$points[0], min($points[1], $now)] : [null, null];
    }

    private function monthsText($months)
    {
        $y = intdiv((int) $months, 12);
        $m = $months % 12;

        return trim(($y ? $y . ' Year' . ($y > 1 ? 's' : '') : '') . ($m ? ' ' . $m . ' Month' . ($m > 1 ? 's' : '') : '')) ?: null;
    }

    private function highestEducation(array $edu)
    {
        $ranks = [
            6 => '/\b(ph\.?\s?d|doctorate)\b/i',
            5 => '/\b(m\.?\s?(tech|sc|com|a|e|b\.?a|c\.?a|phil|ed)|mba|mca|pgdm|pgdca|post\s?grad\w*|master\w*)\b/i',
            4 => '/\b(b\.?\s?(tech|sc|com|a|e|b\.?a|c\.?a|ed|pharma?|arch)|bba|bca|llb|mbbs|graduat\w*|bachelor\w*)\b/i',
            3 => '/\b(diploma|iti|polytechnic)\b/i',
            2 => '/\b(12\s?th|xii|hsc|intermediate|higher\s?secondary|senior\s?secondary)\b/i',
        ];
        $best = [];
        $high = -1;
        foreach ($edu as $e) {
            $degree = (string) $this->text($e['degree'] ?? $e['qualification'] ?? null);
            if ($degree === '') {
                continue;
            }
            $rank = 1;
            foreach ($ranks as $r => $re) {
                if (preg_match($re, $degree)) {
                    $rank = $r;
                    break;
                }
            }
            if ($rank > $high) {
                $high = $rank;
                $best = $e;
            }
        }

        return $best;
    }

    /** "Vijay Nagar, Jabalpur, Madhya Pradesh - 482002" -> city + state */
    private function splitAddress($address)
    {
        if (!$address) {
            return [];
        }
        $clean = function ($s) {
            return trim(preg_replace(['/\bindia\b/i', '/\b\d{5,6}\b/', '/\s+/'], ['', '', ' '], $s), " \t\n\r-–.,:()");
        };
        $parts = array_values(array_filter(array_map($clean, preg_split('/[,\n]+/', $address))));

        for ($i = count($parts) - 1; $i >= 0; $i--) {
            foreach (self::STATES as $state) {
                if (!preg_match('/^(.*?)[\s\-(]*\b' . $state . '$/i', $parts[$i], $m)) {
                    continue;
                }
                $city = $clean($m[1]) ?: ($parts[$i - 1] ?? null);
                if (in_array($state, ['Delhi', 'Chandigarh'], true)) {
                    $city = $state;
                }

                return ['state' => $state, 'city' => $this->isPlace($city) ? $city : null];
            }
        }

        $only = end($parts);

        return count($parts) <= 2 && $this->isPlace($only) ? ['city' => $only] : [];
    }

    private function isPlace($s)
    {
        return is_string($s) && $s !== '' && !preg_match('/\d/', $s) && str_word_count($s) <= 3;
    }

    // ------------------------------------------------------------------ helpers

    /** Pehle mobile, phir email. Kai rows hon to apni category wali pehle. */
    private function findExisting($mobile, $email, $category)
    {
        $pick = function ($rows) use ($category) {
            return $rows->firstWhere('software_category', $category) ?: $rows->first();
        };

        if ($mobile) {
            $forms = [$mobile, '0' . $mobile, '91' . $mobile, '+91' . $mobile, '+91-' . $mobile, '+91 ' . $mobile];
            if ($found = $pick(Candidate::whereIn('mobile', $forms)->orderBy('id')->limit(20)->get())) {
                return $found;
            }
        }

        return $email ? $pick(Candidate::where('email', $email)->orderBy('id')->limit(20)->get()) : null;
    }

    private function storeResume($file, $original, $source)
    {
        $ext  = strtolower($file->getClientOriginalExtension());
        $safe = trim(preg_replace('/[^A-Za-z0-9]+/', '_', pathinfo($original, PATHINFO_FILENAME)), '_');
        $name = time() . '_' . uniqid() . '_' . strtoupper($source) . '_' . substr($safe, 0, 100) . '.' . $ext;

        if (!Storage::disk(self::RESUME_DISK)->putFileAs(self::RESUME_DIR, $file, $name)) {
            throw new \RuntimeException('Resume could not be stored on disk: ' . self::RESUME_DISK);
        }

        return $name;
    }

    private function detectSource($picked, $filename)
    {
        if (in_array($picked, self::SOURCES, true)) {
            return $picked;
        }
        foreach (['Naukri', 'Apna', 'Shine'] as $s) {
            if (preg_match('/(^|[^a-z])' . $s . '([^a-z]|$)/i', $filename)) {
                return $s;
            }
        }

        return 'Other';
    }

    private function filledPercentage(Candidate $c)
    {
        $filled = 0;
        foreach (self::PERCENT_FIELDS as $f) {
            if (trim((string) ($c->getAttributes()[$f] ?? '')) !== '') {
                $filled++;
            }
        }

        return round($filled / count(self::PERCENT_FIELDS) * 100, 2);
    }

    private function mobile($v)
    {
        $v = is_array($v) ? implode(' ', array_filter($v, 'is_scalar')) : (string) $v;
        // "+91-98938 83944 / 0761..." me se pehla sahi Indian mobile
        if (preg_match('/(?<!\d)(?!0\d{2,4}-\d{6,8}\b)(?:\+?91|0)?[\s\-]*([6-9](?:[\s\-]?\d){9})(?!\d)/', $v, $m)) {
            return preg_replace('/\D/', '', $m[1]);
        }

        return null;
    }

    private function birthDate($v)
    {
        $v = $this->text($v);
        if (!$v) {
            return null;
        }
        $v = preg_replace('/(\d)(st|nd|rd|th)\b/i', '$1', $v);
        try {
            // 05/08/1998 ko India format (din/mahina) me padho
            $date = preg_match('#^(\d{1,2})[/.\-](\d{1,2})[/.\-](\d{4})$#', $v, $m)
                ? (checkdate((int) $m[2], (int) $m[1], (int) $m[3]) ? Carbon::create($m[3], $m[2], $m[1]) : null)
                : (preg_match('/\d{4}/', $v) && preg_match('/\d.*\D.*\d/', $v) ? Carbon::parse($v) : null);
        } catch (\Throwable $e) {
            return null;
        }

        return $date && $date->year >= 1940 && $date->lt(now()->subYears(14)) ? $date->format('Y-m-d') : null;
    }

    private function pickWord($v, array $words)
    {
        $v = strtolower((string) $this->text($v));
        foreach ($words as $w) {
            if (preg_match('/\b' . $w . '\b/', $v)) {
                return $w;
            }
        }

        return null;
    }

    private function listText($v)
    {
        return is_array($v)
            ? (implode(', ', array_unique(array_filter(array_map([$this, 'text'], $v)))) ?: null)
            : $this->text($v);
    }

    private function text($v)
    {
        if (!is_scalar($v) || is_bool($v)) {
            return null;
        }
        $v = trim(preg_replace('/\s+/u', ' ', (string) $v) ?? '');

        return $v === '' || in_array(strtolower($v), ['null', 'none', 'n/a', 'na', '-', 'not specified', 'not mentioned'], true) ? null : $v;
    }

    private function json($v)
    {
        return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function fail($message, $code = 'failed', $name = null)
    {
        return response()->json(['status' => false, 'code' => $code, 'message' => $message, 'name' => $name], 422);
    }
}
