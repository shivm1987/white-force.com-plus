<?php

namespace App\Imports;

use App\Models\Candidate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToCollection;

/**
 * High-Performance NaukriResponseImport
 *
 * Designed to prevent gateway timeouts on large sheets:
 * 1. Single-query duplicate lookup in bulk (instead of 1 query per row).
 * 2. In-memory O(1) hash map check for mobile & email existence.
 * 3. In-file duplicate detection (same candidate multiple times in sheet).
 * 4. High-speed batch insert (chunks of 250 rows).
 */
class NaukriResponseImport implements ToCollection
{
    public int $importedCount   = 0;
    public int $duplicateCount  = 0;
    public int $skippedCount    = 0;

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        $userId = Auth::id();
        $softwareCategory = Auth::user()->software_category ?? 'candidates-master';

        // ── Phase 1: Collect valid candidate data and phone/email lists in-memory ──
        $validCandidates = [];
        $mobilesToLookup = [];
        $emailsToLookup  = [];

        foreach ($rows as $index => $row) {
            $rawRow = $row->toArray();

            // Detect and skip header row(s)
            $col0 = strtolower($this->clean($rawRow[0] ?? ''));
            $col2 = strtolower($this->clean($rawRow[2] ?? ''));
            $col4 = strtolower($this->clean($rawRow[4] ?? ''));
            if (
                strpos($col0, 'job title') !== false ||
                $col2 === 'name' ||
                strpos($col4, 'phone') !== false ||
                strpos($col4, 'mobile') !== false
            ) {
                continue; // Skip header row
            }

            $name      = $this->clean($rawRow[2] ?? '');
            $email     = strtolower($this->clean($rawRow[3] ?? ''));
            $rawMobile = $this->clean($rawRow[4] ?? '');

            // Skip blank/empty rows
            if (empty($name) && empty($rawMobile) && empty($email)) {
                $this->skippedCount++;
                continue;
            }

            // Normalize mobile to last 10 digits
            $mobile = preg_replace('/[^0-9]/', '', $rawMobile);
            if (strlen($mobile) > 10) {
                $mobile = substr($mobile, -10);
            }

            if (empty($mobile) || strlen($mobile) < 10) {
                $this->skippedCount++;
                continue;
            }

            $validCandidates[] = [
                'raw'    => $rawRow,
                'name'   => $name,
                'email'  => !empty($email) ? $email : null,
                'mobile' => $mobile,
            ];

            $mobilesToLookup[$mobile] = true;
            if (!empty($email)) {
                $emailsToLookup[$email] = true;
            }
        }

        if (empty($validCandidates)) {
            return;
        }

        // ── Phase 2: Ultra-Fast Bulk Database Duplicacy Check (1-2 queries total) ──
        $existingMobiles = [];
        if (!empty($mobilesToLookup)) {
            $mobileChunks = array_chunk(array_keys($mobilesToLookup), 1000);
            foreach ($mobileChunks as $chunk) {
                $found = Candidate::whereIn('mobile', $chunk)->pluck('mobile')->toArray();
                foreach ($found as $m) {
                    $existingMobiles[$m] = true;
                }
            }
        }

        $existingEmails = [];
        if (!empty($emailsToLookup)) {
            $emailChunks = array_chunk(array_keys($emailsToLookup), 1000);
            foreach ($emailChunks as $chunk) {
                $found = Candidate::whereIn('email', $chunk)->pluck('email')->toArray();
                foreach ($found as $e) {
                    $existingEmails[strtolower($e)] = true;
                }
            }
        }

        // ── Phase 3: Filter duplicates and prepare batch records ──
        $seenInThisFile   = [];
        $batchToInsert    = [];
        $now              = now();

        foreach ($validCandidates as $item) {
            $mobile = $item['mobile'];
            $email  = $item['email'];
            $raw    = $item['raw'];

            // 1. Prevent duplicate within the uploaded sheet itself
            if (isset($seenInThisFile[$mobile])) {
                $this->duplicateCount++;
                continue;
            }
            $seenInThisFile[$mobile] = true;

            // 2. Prevent duplicate already existing in candidates table
            if (isset($existingMobiles[$mobile]) || (!empty($email) && isset($existingEmails[$email]))) {
                $this->duplicateCount++;
                continue;
            }

            // ── Parse row fields ──
            $jobTitle      = $this->clean($raw[0] ?? '');
            $dateApplied   = $this->clean($raw[1] ?? '');
            $name          = $item['name'];
            $currentLoc    = $this->clean($raw[5] ?? '');
            $preferredLoc  = $this->clean($raw[6] ?? '');
            $experience    = $this->clean($raw[7] ?? '');
            $currentComp   = $this->clean($raw[8] ?? '');
            $currentTitle  = $this->clean($raw[9] ?? '');
            $department    = $this->clean($raw[10] ?? '');
            $role          = $this->clean($raw[11] ?? '');
            $industry      = $this->clean($raw[12] ?? '');
            $skills        = $this->clean($raw[13] ?? '');
            $annualSalary  = $this->clean($raw[14] ?? '');
            $noticePeriod  = $this->clean($raw[15] ?? '');
            $headline      = $this->clean($raw[16] ?? '');
            $summary       = $this->clean($raw[17] ?? '');
            $ugDegree      = $this->clean($raw[18] ?? '');
            $ugSpec        = $this->clean($raw[19] ?? '');
            $ugUniversity  = $this->clean($raw[20] ?? '');
            $ugYear        = $this->clean($raw[21] ?? '');
            $pgDegree      = $this->clean($raw[22] ?? '');
            $pgSpec        = $this->clean($raw[23] ?? '');
            $pgUniversity  = $this->clean($raw[24] ?? '');
            $pgYear        = $this->clean($raw[25] ?? '');
            $gender        = $this->clean($raw[26] ?? '');
            $maritalStatus = $this->clean($raw[27] ?? '');
            $hometown      = $this->clean($raw[28] ?? '');
            $pinCode       = $this->clean($raw[29] ?? '');
            $dob           = $this->clean($raw[31] ?? '');
            $address       = $this->clean($raw[32] ?? '');
            $naukSource    = $this->clean($raw[33] ?? '');

            // Custom screening answer columns (index 34+)
            $screeningAnswers = [];
            for ($i = 34; $i < count($raw); $i++) {
                if (!empty($raw[$i])) {
                    $screeningAnswers["screening_ans_col_{$i}"] = $this->clean($raw[$i] ?? '');
                }
            }

            // Parse salary in Lakhs
            $salaryInLakh = null;
            if (!empty($annualSalary)) {
                preg_match('/[\d.]+/', str_replace(',', '', $annualSalary), $salaryMatch);
                if (!empty($salaryMatch[0])) {
                    $rawVal = (float) $salaryMatch[0];
                    if ($rawVal > 1000) {
                        $salaryInLakh = (string) round($rawVal / 100000, 2);
                    } else {
                        $salaryInLakh = (string) $rawVal;
                    }
                }
            }

            // Parse experience (e.g. "3 Year(s) 2 Month(s)" -> "3.2")
            $expFormatted = null;
            if (!empty($experience)) {
                if (stripos($experience, 'Fresher') !== false) {
                    $expFormatted = '0';
                } elseif (preg_match('/(\d+)\s*Year/i', $experience, $yMatch)) {
                    $years = (int) $yMatch[1];
                    $months = 0;
                    if (preg_match('/(\d+)\s*Month/i', $experience, $mMatch)) {
                        $months = (int) $mMatch[1];
                    }
                    $expFormatted = $years . ($months > 0 ? '.' . $months : '');
                } else {
                    $expFormatted = $experience;
                }
            }

            // Build qualification (PG priority over UG)
            $qualification = null;
            if (!empty($pgDegree) && strtoupper($pgDegree) !== 'NA') {
                $qualification = $pgDegree . (!empty($pgSpec) && strtoupper($pgSpec) !== 'NA' ? ' (' . $pgSpec . ')' : '');
            } elseif (!empty($ugDegree) && strtoupper($ugDegree) !== 'NA') {
                $qualification = $ugDegree . (!empty($ugSpec) && strtoupper($ugSpec) !== 'NA' ? ' (' . $ugSpec . ')' : '');
            }

            // Full Raw JSON
            $resumeParserJson = json_encode([
                'source'                  => 'naukri_response',
                'job_title'               => $jobTitle,
                'date_of_application'     => $dateApplied,
                'name'                    => $name,
                'email'                   => $email,
                'phone'                   => $mobile,
                'current_location'        => $currentLoc,
                'preferred_locations'     => $preferredLoc,
                'total_experience'        => $experience,
                'current_company'         => $currentComp,
                'current_designation'     => $currentTitle,
                'department'              => $department,
                'role'                    => $role,
                'industry'                => $industry,
                'key_skills'              => $skills,
                'annual_salary'           => $annualSalary,
                'notice_period'           => $noticePeriod,
                'resume_headline'         => $headline,
                'summary'                 => $summary,
                'ug_degree'               => $ugDegree,
                'ug_specialization'       => $ugSpec,
                'ug_university'           => $ugUniversity,
                'ug_year'                 => $ugYear,
                'pg_degree'               => $pgDegree,
                'pg_specialization'       => $pgSpec,
                'pg_university'           => $pgUniversity,
                'pg_year'                 => $pgYear,
                'gender'                  => $gender,
                'marital_status'          => $maritalStatus,
                'hometown'                => $hometown,
                'pin_code'                => $pinCode,
                'date_of_birth'           => $dob,
                'permanent_address'       => $address,
                'naukri_source'           => $naukSource,
                'screening_answers'       => $screeningAnswers,
            ], JSON_UNESCAPED_UNICODE);

            $batchToInsert[] = [
                'name'                  => $name ?: null,
                'mobile'                => $mobile,
                'email'                 => $email,
                'experience'            => $expFormatted,
                'total_experience'      => $expFormatted,
                'current_company'       => !empty($currentComp) && strtoupper($currentComp) !== 'NA' ? $currentComp : null,
                'current_title'         => !empty($currentTitle) && strtoupper($currentTitle) !== 'NA' ? $currentTitle : null,
                'current_location'      => !empty($currentLoc) ? $currentLoc : null,
                'preferred_location'    => !empty($preferredLoc) ? $preferredLoc : null,
                'city'                  => !empty($hometown) && strtoupper($hometown) !== 'NA' ? $hometown : null,
                'pin_code'              => !empty($pinCode) && strtoupper($pinCode) !== 'NA' ? $pinCode : null,
                'address'               => !empty($address) && strtoupper($address) !== 'NA' ? $address : null,
                'industry'              => !empty($industry) ? $industry : null,
                'skills'                => !empty($skills) ? $skills : null,
                'current_salary'        => $salaryInLakh,
                'notice_period'         => !empty($noticePeriod) ? $noticePeriod : null,
                'gender'                => !empty($gender) && strtoupper($gender) !== 'NA' ? $gender : null,
                'marital_status'        => !empty($maritalStatus) && strtoupper($maritalStatus) !== 'NA' ? $maritalStatus : null,
                'date_of_birth'         => $this->parseDate($dob),
                'highest_qualification' => $qualification,
                'source'                => 'Naukri Response',
                'job_title'             => $jobTitle ?: null,
                'resume_parser_json'    => $resumeParserJson,
                'is_active'             => 1,
                'created_by'            => $userId,
                'software_category'     => $softwareCategory,
                'added_by_type'         => 'naukri_import',
                'created_at'            => $now,
                'updated_at'            => $now,
            ];

            // ── Phase 4: High-speed batch insert every 250 rows ──
            if (count($batchToInsert) >= 250) {
                Candidate::insert($batchToInsert);
                $this->importedCount += count($batchToInsert);
                $batchToInsert = [];
            }
        }

        // Insert any remaining candidates in the last batch
        if (!empty($batchToInsert)) {
            Candidate::insert($batchToInsert);
            $this->importedCount += count($batchToInsert);
            $batchToInsert = [];
        }
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function clean($value): string
    {
        return trim(str_replace(["\r", "\n", "\t"], ' ', (string) $value));
    }

    private function parseDate(string $dateStr): ?string
    {
        if (empty($dateStr) || strtoupper($dateStr) === 'NA') {
            return null;
        }
        // Must contain at least a 2-digit or 4-digit year so incomplete dates like "22-Jan" don't become current year
        if (!preg_match('/\d{4}/', $dateStr) && !preg_match('/\d{1,2}[-\/]\d{1,2}[-\/]\d{2}/', $dateStr)) {
            return null;
        }
        try {
            return \Carbon\Carbon::parse($dateStr)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
