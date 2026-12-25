<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ShineDataController extends Controller
{
    // Form se aane wale text columns ('experience' alag handle hota hai: yes/no column hai)
    private $fields = [
        'name',
        'mobile',
        'email',
        'current_company',
        'current_title',
        'current_location',
        'preferred_location',
        'country',
        'state',
        'city',
        'address',
        'pin_code',
        'highest_qualification',
        'highest_qualification_type',
        'highest_qualification_year',
        'date_of_birth',
        'is_relocate',
        'current_salary_in_lakh',
        'marital_status',
        'languages',
        'notice_period',
        'gender',
        'communication',
        'skills',
        'last_company',
    ];

    private $files = ['image'];

    // Experience dropdown -> total_experience (range ki lower value)
    private $experienceRanges = [
        'fresher' => 0,
        '0-1' => 0,
        '1-2' => 1,
        '2-3' => 2,
        '3-5' => 3,
        '5-8' => 5,
        '8-10' => 8,
        '10+' => 10,
    ];

    // ---------- Page ----------
    public function shineData($enc_id)
    {
        $candidate = Candidate::find($this->dec($enc_id));
        if (!$candidate) {
            abort(404);
        }

        $prefill = $candidate->only(array_merge(['id', 'resume_file'], $this->fields));

        $prefill['date_of_birth']  = $this->toDate($candidate->date_of_birth);
        $prefill['gender']         = $this->normalizeGender($candidate->gender);
        $prefill['marital_status'] = $this->normalizeMarital($candidate->marital_status);
        $prefill['image']          = $this->imageUrl($candidate->image);

        return view('shine_data.shine_data', [
            'prefill'        => $prefill,
            'enc_id'         => $enc_id,
            'experienceList' => $this->experienceList($candidate),
            'educationList'  => $this->educationList($candidate),
            'skillsList'     => $this->skillsList($candidate->skills),
            'experienceRange' => $this->experienceRange($candidate->experience, $candidate->total_experience),
            'resume'         => $this->resumeInfo($candidate->resume_file),
        ]);
    }

    // ---------- Resume upload -> parse -> DB update -> JSON for autofill ----------
    public function parse(Request $request, $enc_id)
    {
        $request->validate(['resume' => 'required|file|mimes:pdf,doc,docx|max:10240']);

        $cid      = $this->dec($enc_id);
        $existing = Candidate::where('id', $cid)->first();
        if (!$existing) {
            return response()->json(['status' => false, 'message' => 'Invalid link.'], 404);
        }

        $file     = $request->file('resume');
        $original = $file->getClientOriginalName();
        $raw      = $this->callParser($file);
        $parsed   = $raw ? $this->normalize($raw) : [];

        // Address se guess hui values purane sahi data ko overwrite nahi karengi
        foreach (['city', 'state', 'country', 'current_location'] as $k) {
            if (!empty($existing->$k)) {
                unset($parsed[$k]);
            }
        }

        // Dusre candidate ka mobile/email is record me nahi aana chahiye
        foreach (['mobile', 'email'] as $k) {
            if (!empty($parsed[$k]) && $this->usedByAnother($k, $parsed[$k], $cid)) {
                unset($parsed[$k]);
            }
        }

        // Parser fail ho to bhi resume save rahega
        $fname = time() . '_resume_file_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
        $file->move(public_path('uploads/candidates'), $fname);

        $data = $parsed;
        $data['resume_file'] = 'uploads/candidates/' . $fname;
        if ($raw) {
            $data['resume_parser_json'] = $this->legacyJson($raw);
        }

        \Log::info('SAVE before update', [
            'edu_input' => $request->input('education_details'),
            'edu_in_data' => $data['education_details'] ?? 'NOT SET',
            'hq' => $data['highest_qualification'] ?? 'NOT SET',
        ]);

        $cols = Schema::getColumnListing('candidates');
        $data = array_intersect_key($data, array_flip($cols));
        if (in_array('updated_at', $cols)) {
            $data['updated_at'] = Carbon::now();
        }

        Candidate::where('id', $cid)->update($data);
        $this->touchCandidateModel($cid);

        return response()->json([
            'status'  => true,
            'parsed'  => (bool) $raw,
            'data'    => $parsed,
            'resume'  => $this->resumeInfo($data['resume_file']),
            'message' => $raw ? '' : 'Your resume has been uploaded, but its details could not be read. Please fill in the form manually.',
        ]);
    }

    private function callParser($file)
    {
        $cfg = config('services.resume_parser');

        try {
            $res = Http::timeout(120)
                ->withHeaders(['x-api-key' => $cfg['key']])
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post($cfg['url']);

            $json = $res->json();

            if (!$res->successful() || !is_array($json) || in_array($json['status'] ?? '', ['failed', 'error'], true)) {
                Log::warning('Shine resume parse failed', ['status' => $res->status(), 'body' => substr($res->body(), 0, 500)]);
                return null;
            }

            return $json;
        } catch (\Throwable $e) {
            Log::warning('Shine resume parser unreachable: ' . $e->getMessage());
            return null;
        }
    }

    // Parser response -> candidates columns + autofill data
    private function normalize($raw)
    {
        $d   = $raw['data'] ?? $raw;
        $out = [];

        $out['name']   = $this->cleanText($d['name'] ?? null);
        $out['email']  = filter_var(trim((string) ($d['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: null;
        $out['mobile'] = $this->cleanMobile($d['phone'] ?? null);

        $out['gender']         = $this->normalizeGender($d['gender'] ?? null);
        $out['marital_status'] = $this->normalizeMarital($d['marital_status'] ?? null);
        $out['date_of_birth']  = $this->toDate($d['date_of_birth'] ?? null);

        // Address
        $address = $this->cleanText($d['candidate_address'] ?? null);
        $out['address'] = $address;
        $out = array_merge($out, $this->addressParts($address));
        $pin = preg_replace('/\D+/', '', (string) ($d['pincode_postal_code'] ?? ''));
        if (strlen($pin) === 6) {
            $out['pin_code'] = $pin;
        }

        // Experience
        $experience = $this->parsedExperience($d['experience'] ?? []);
        if ($experience) {
            $current = $experience[0];
            foreach ($experience as $row) {
                if ($row['is_current_company']) {
                    $current = $row;
                    break;
                }
            }

            $out['experience']         = 'yes';
            $out['current_company']    = $current['company_name'];
            $out['current_title']      = $current['designation'];
            $out['last_company']       = $this->previousCompany($experience, $current['company_name']);
            $out['experience_details'] = $this->jsonList($experience);
            $out['experience_list']    = $experience;

            $total = $this->totalYears($experience);
            if ($total !== null) {
                $out['total_experience'] = (string) $total;
                $out['experience_range'] = $this->experienceRange('yes', $total);
            }
        }

        // Education (education[0] = latest)
        $education = $this->parsedEducation($d['education'] ?? []);
        if ($education) {
            $out['highest_qualification']      = $education[0]['education_name'];
            $out['highest_qualification_type'] = $education[0]['education_type'];
            $out['highest_qualification_year'] = $education[0]['education_year'];
            $out['education_details']          = $this->jsonList($education);
            $out['education_list']             = $education;
        }

        // Skills / languages
        $skills = $this->skillsList($d['skills'] ?? []);
        if ($skills) {
            $out['skills']      = implode(', ', $skills);
            $out['skills_list'] = $skills;
        }
        $languages = $this->skillsList($d['known_languages'] ?? []);
        if ($languages) {
            $out['languages'] = implode(', ', $languages);
        }

        $out = array_filter($out, function ($v) {
            return $v !== null && $v !== '' && $v !== [];
        });

        // Low confidence -> frontend par review message
        $score = $raw['parse_score'] ?? $d['parse_score'] ?? null;
        $out['_needs_review'] = !empty($raw['needs_review']) || !empty($d['needs_review'])
            || ($score !== null && (float) $score < 55);

        return $out;
    }

    private function parsedExperience($rows)
    {
        $list = [];
        foreach ((array) $rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $company = $this->cleanText($row['company'] ?? $row['company_name'] ?? null);
            $title   = $this->cleanText($row['title'] ?? $row['designation'] ?? null);
            if (!$company && !$title) {
                continue;
            }

            $period = $this->parsePeriod($row['duration'] ?? '');
            $start  = $this->toMonth($row['start_date'] ?? null) ?: $period['start'];
            $end    = $this->toMonth($row['end_date'] ?? null) ?: $period['end'];

            $list[] = [
                'company_name'       => $company,
                'designation'        => $title,
                'current_salary'     => null,
                'total_experience'   => $period['years'],
                'is_current_company' => $period['current'],
                'start_date'         => $start,
                'end_date'           => $period['current'] ? null : $end,
                'location'           => $this->cleanText($row['location'] ?? null),
            ];
        }
        return $list;
    }

    private function parsedEducation($rows)
    {
        $list = [];
        foreach ((array) $rows as $row) {
            if (is_string($row)) {
                $row = ['degree' => $row];
            }
            if (!is_array($row)) {
                continue;
            }

            $degree = $this->cleanText($row['degree'] ?? $row['education_name'] ?? $row['qualification'] ?? null);
            if (!$degree) {
                continue;
            }

            $period = $this->parsePeriod($row['year'] ?? $row['duration'] ?? $row['education_year'] ?? '');
            $start  = $this->toMonth($row['start_date'] ?? null) ?: $period['start'];
            $end    = $this->toMonth($row['end_date'] ?? null) ?: $period['end'];

            // Sirf ek date mile to wo passing date hai
            if ($start && !$end && !$period['current']) {
                $end   = $start;
                $start = null;
            }

            // Sirf saal mila ("2024") to month guess nahi karna
            $year = $end ? substr($end, 0, 4) : null;
            if ($year && preg_match('/^[\d\s\-–—\/to]+$/i', (string) ($row['year'] ?? '')) && !preg_match('/\d{1,2}\/\d{4}/', (string) $row['year'])) {
                $start = null;
                $end   = null;
            }

            $list[] = [
                'education_type' => $this->educationType($degree),
                'education_name' => $degree,
                'education_year' => $year,
                'university'     => $this->cleanText(
                    $row['institution'] ?? $row['university'] ?? $row['college'] ?? $row['institute'] ?? $row['school'] ?? null
                ),
                'start_date'     => $start,
                'end_date'       => $period['current'] ? null : $end,
                'is_current'     => $period['current'],
                'location'       => $this->cleanText($row['location'] ?? null),
            ];
        }
        return $list;
    }

    // New parser response -> legacy resume_parser_json shape
    private function legacyJson($raw)
    {
        $d = $raw['data'] ?? $raw;

        $dob = [];
        if (!empty($d['date_of_birth'])) {
            try {
                $c = Carbon::createFromFormat('d-m-Y', $d['date_of_birth']);
                $dob = [$c->format('d-M-Y'), $c->format('d-m-Y')];
            } catch (\Throwable $e) {
                $dob = [$d['date_of_birth']];
            }
        }

        $legacy = [
            'Name'    => !empty($d['name']) ? [$d['name']] : [],
            'Email'   => !empty($d['email']) ? [$d['email']] : [],
            'Phone'   => !empty($d['phone']) ? [$this->cleanMobile($d['phone'])] : [],
            'Address' => !empty($d['candidate_address']) ? [$d['candidate_address']] : [],
            'Gender'  => !empty($d['gender']) ? [$d['gender']] : [],
            'DOB'     => $dob,
        ];

        return json_encode($legacy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // ---------- Save Changes ----------
    public function save(Request $request, $enc_id)
    {
        \Log::info('SAVE hit', ['enc_id' => $enc_id, 'keys' => array_keys($request->all())]);
        $id       = $this->dec($enc_id);
        $existing = Candidate::where('id', $id)->first();
        if (!$existing) {
            abort(404);
        }

        try {
            $request->validate([
                'name'   => 'required|string|max:255',
                'mobile' => 'required|digits_between:10,15',
                'email'  => 'nullable|email',
                'image'  => 'nullable|mimes:jpg,jpeg,png,webp|max:3072',
                'date_of_birth' => 'nullable|date|before_or_equal:today',
            ]);
            \Log::info('SAVE passed validation', ['edu' => $request->input('education_details')]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('SAVE validation failed', $e->errors());
            throw $e;
        }

        foreach (['mobile' => 'mobile number', 'email' => 'email address'] as $col => $label) {
            $value = $request->input($col);
            if ($value && $value !== $existing->$col && $this->usedByAnother($col, $value, $id)) {
                return back()->withInput()->withErrors([$col => 'This ' . $label . ' is already registered with another candidate.']);
            }
        }

        $data = [];
        foreach ($this->fields as $f) {
            $v = $request->input($f);
            $data[$f] = is_array($v) ? implode(', ', $v) : $v;
        }

        // Current CTC column me sirf number jayega ("5 LPA" -> 5)
        if (preg_match('/\d+(\.\d+)?/', (string) $data['current_salary_in_lakh'], $m)) {
            $data['current_salary'] = $m[0];   // table me column current_salary hai
        }

        unset($data['current_salary_in_lakh']);
        if ($data['notice_period'] !== null && $data['notice_period'] !== '') {
            $data['notice_period'] = $data['notice_period'] . ' days';
        }

        // Experience dropdown -> experience (yes/no) + total_experience
        $range = $request->input('experience_range');
        if (isset($this->experienceRanges[$range])) {
            $data['experience'] = $range === 'fresher' ? 'no' : 'yes';
            if ($range !== $this->experienceRange($existing->experience, $existing->total_experience)) {
                $data['total_experience'] = (string) $this->experienceRanges[$range];
            }
        }

        foreach ($this->files as $f) {
            if ($request->hasFile($f)) {
                $name = time() . '_' . $f . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $request->file($f)->getClientOriginalName());
                $request->file($f)->move(public_path('uploads/candidates'), $name);
                $data[$f] = 'uploads/candidates/' . $name;
            }
        }

        // blank values se purana data overwrite na ho
        $data = array_filter($data, function ($v) {
            return $v !== null && $v !== '';
        });

        // Company / Education / Skills cards: list khaali ho to bhi save hogi (delete ke liye)
        // JS har submit par dono lists bhejta hai, to yahan DB ke purane value par depend nahi karna
        if ($request->filled('experience_details')) {
            $data = array_merge($data, $this->experienceColumns($request->input('experience_details')));
        }
        if ($request->filled('education_details')) {
            $data = array_merge($data, $this->educationColumns($request->input('education_details')));
        }
        if ($request->has('skills') && !$request->filled('skills')) {
            $data['skills'] = null;
        }

        $cols = Schema::getColumnListing('candidates');

        // Jo keys table me nahi hain wo chup-chaap drop ho jati hain, unhe log karo
        $dropped = array_keys(array_diff_key($data, array_flip($cols)));
        if ($dropped) {
            \Log::warning('SAVE dropped columns (not in candidates table)', ['columns' => $dropped]);
        }

        $data = array_intersect_key($data, array_flip($cols));
        if (in_array('updated_at', $cols)) {
            $data['updated_at'] = Carbon::now();
        }

        try {
            $existing->forceFill($data);
            $affected = $existing->save() ? 1 : 0;
        } catch (\Throwable $e) {
            \Log::error('SAVE update failed: ' . $e->getMessage(), [
                'education_in_data' => $data['education_details'] ?? 'NOT SET',
                'qual' => [
                    $data['highest_qualification'] ?? null,
                    $data['highest_qualification_type'] ?? null,
                    $data['highest_qualification_year'] ?? null,
                ],
            ]);
            return back()->withInput()->withErrors(['save' => 'Could not save: ' . $e->getMessage()]);
        }

        \Log::info('SAVE after update', [
            'id' => $id,
            'affected' => $affected,
            'edu_in_data' => $data['education_details'] ?? 'NOT SET',
            'edu_db_now' => \DB::table('candidates')->where('id', $id)->value('education_details'),
        ]);

        return redirect()->route('shine_data.show', $enc_id)->with('success', 'Your profile has been updated successfully.');
    }

    private function experienceColumns($json)
    {
        $list = [];
        foreach (array_slice($this->decodeList($json), 0, 30) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $company = $this->cleanText($row['company_name'] ?? null);
            $title   = $this->cleanText($row['designation'] ?? null);
            if (!$company && !$title) {
                continue;
            }

            $isCurrent = filter_var($row['is_current_company'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $list[] = [
                'company_name'       => $company,
                'designation'        => $title,
                'current_salary'     => $this->cleanText($row['current_salary'] ?? null),
                'total_experience'   => $this->cleanText($row['total_experience'] ?? null),
                'is_current_company' => $isCurrent,
                'start_date'         => $this->toMonth($row['start_date'] ?? null),
                'end_date'           => $isCurrent ? null : $this->toMonth($row['end_date'] ?? null),
                'location'           => $this->cleanText($row['location'] ?? null),
            ];
        }

        $current = $list[0] ?? null;
        foreach ($list as $row) {
            if ($row['is_current_company']) {
                $current = $row;
                break;
            }
        }

        return [
            'experience_details' => $this->jsonList($list),
            'current_company'    => $current['company_name'] ?? null,
            'last_company'       => $current ? $this->previousCompany($list, $current['company_name']) : null,
        ];
    }

    private function educationColumns($json)
    {
        $list = [];
        foreach (array_slice($this->decodeList($json), 0, 30) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $degree = $this->cleanText($row['education_name'] ?? null);
            if (!$degree) {
                continue;
            }

            $isCurrent = filter_var($row['is_current'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $end = $isCurrent ? null : $this->toMonth($row['end_date'] ?? null);

            $list[] = [
                'education_type' => $this->educationType($degree) ?: $this->cleanText($row['education_type'] ?? null),
                'education_name' => $degree,
                'education_year' => $end ? substr($end, 0, 4) : $this->cleanText($row['education_year'] ?? null),
                'university'     => $this->cleanText($row['university'] ?? null),
                'start_date'     => $this->toMonth($row['start_date'] ?? null),
                'end_date'       => $end,
                'is_current'     => $isCurrent,
                'location'       => $this->cleanText($row['location'] ?? null),
            ];
        }

        return [
            'education_details'          => $this->jsonList($list),
            'highest_qualification'      => $list[0]['education_name'] ?? null,
            'highest_qualification_type' => $list[0]['education_type'] ?? null,
            'highest_qualification_year' => $list[0]['education_year'] ?? null,
        ];
    }

    // ---------- Page load data ----------
    private function experienceList($candidate)
    {
        $raw  = $candidate->getRawOriginal('experience_details');
        $rows = $this->decodeList($raw);

        // Purane records me details nahi hain to current company se card banao
        if (!$rows && ($candidate->current_company || $candidate->current_title)) {
            $rows = [[
                'company_name'       => $candidate->current_company,
                'designation'        => $candidate->current_title,
                'is_current_company' => true,
                'location'           => $candidate->current_location,
                'current_salary'     => $candidate->current_salary_in_lakh,
            ]];
        }

        return $this->decodeList($this->experienceColumns($this->jsonList($rows))['experience_details']);
    }

    private function educationList($candidate)
    {
        $raw  = $candidate->getRawOriginal('education_details');
        $rows = $this->decodeList($raw);

        if (!$rows && ($candidate->highest_qualification || $candidate->highest_qualification_type)) {
            $rows = [[
                'education_type' => $candidate->highest_qualification_type,
                'education_name' => $candidate->highest_qualification ?: $candidate->highest_qualification_type,
                'education_year' => $candidate->highest_qualification_year,
            ]];
        }

        return $this->decodeList($this->educationColumns($this->jsonList($rows))['education_details']);
    }

    private function resumeInfo($path)
    {
        if (!$path) {
            return null;
        }

        $name = basename((string) (parse_url($path, PHP_URL_PATH) ?: $path));
        $name = preg_replace('/^\d+_resume_file_/', '', $name);
        $full = public_path($path);

        $meta = 'Uploaded';
        if (is_file($full)) {
            $meta = number_format(filesize($full) / 1024, 2) . ' kb • '
                . Carbon::createFromTimestamp(filemtime($full), 'Asia/Kolkata')->format('d M Y \a\t g:i a');
        }

        return ['name' => $name, 'meta' => $meta];
    }

    private function imageUrl($path)
    {
        if (!$path) {
            return null;
        }
        return preg_match('#^https?://#i', $path) ? $path : asset($path);
    }

    // ---------- Helpers ----------
    private function usedByAnother($column, $value, $id)
    {
        return Candidate::where($column, $value)->where('id', '!=', $id)->exists();
    }

    private function cleanText($value)
    {
        if (!is_scalar($value)) {
            return null;
        }
        $value = trim(preg_replace('/\s+/u', ' ', (string) $value));
        return $value === '' ? null : mb_substr($value, 0, 255);
    }

    private function cleanMobile($phone)
    {
        $phone = (string) $phone;
        if (preg_match('/(?:\+?91[\s\-]*)?([6-9]\d{9})(?!\d)/', preg_replace('/(?<=\d)[\s\-](?=\d)/', '', $phone), $m)) {
            return $m[1];
        }
        $digits = preg_replace('/\D+/', '', $phone);
        return strlen($digits) >= 10 ? substr($digits, -10) : null;
    }

    private function normalizeGender($value)
    {
        $v = strtolower(trim((string) $value));
        if (in_array($v, ['male', 'm'], true)) {
            return 'male';
        }
        if (in_array($v, ['female', 'f'], true)) {
            return 'female';
        }
        return $v === '' ? null : $v;
    }

    private function normalizeMarital($value)
    {
        $v = strtolower(trim((string) $value));
        if (in_array($v, ['single', 'unmarried', 'un-married', 'not married'], true)) {
            return 'unmarried';
        }
        return $v === '' ? null : $v;
    }

    private function toDate($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d'] as $format) {
            try {
                $c = Carbon::createFromFormat('!' . $format, $value);
                if ($c && $c->format($format) === $value) {
                    return $c->format('Y-m-d');
                }
            } catch (\Throwable $e) {
                // agla format try karo
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    // Kisi bhi date format ko <input type="month"> ke YYYY-MM me
    private function toMonth($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        if (preg_match('/^(\d{4})-(\d{1,2})(?:-\d{1,2})?/', $value, $m)) {
            return $m[1] . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT);
        }
        if (preg_match('/^(?:\d{1,2}[\/\-])?(\d{1,2})[\/\-](\d{4})$/', $value, $m)) {
            return $m[2] . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }
        if (preg_match('/^\d{4}$/', $value)) {
            return $value . '-01';
        }

        try {
            return Carbon::parse('1 ' . $value)->format('Y-m');
        } catch (\Throwable $e) {
            return null;
        }
    }

    // "August 2026 – Present", "07/2020 - 06/2024", "5 years" -> start, end, current, years
    private function parsePeriod($text)
    {
        $text = (string) $text;
        $out  = ['start' => null, 'end' => null, 'current' => false, 'years' => null];

        $out['current'] = (bool) preg_match('/\b(present|current|till\s+date|to\s+date|now|ongoing|pursuing)\b/i', $text);

        preg_match_all('/[A-Za-z]{3,9}\.?,?\s*\'?\d{4}|\d{1,2}[\/\-]\d{4}|\d{4}[\/\-]\d{1,2}|\b(?:19|20)\d{2}\b/', $text, $m);
        $dates = array_values(array_filter(array_map([$this, 'toMonth'], $m[0])));

        $out['start'] = $dates[0] ?? null;
        $out['end']   = $dates[1] ?? null;

        if (preg_match('/(\d+(?:\.\d+)?)\s*\+?\s*(?:years?|yrs?)/i', $text, $y)) {
            $out['years'] = (float) $y[1];
        }
        if (preg_match('/(\d+)\s*(?:months?|mos?)\b/i', $text, $mo)) {
            $out['years'] = round((float) $out['years'] + ((int) $mo[1] / 12), 1);
        }

        return $out;
    }

    // Overlap wale jobs do baar count nahi hote
    private function totalYears($experience)
    {
        $ranges = [];
        $years  = 0;
        $found  = false;
        $now    = (int) date('Y') * 12 + (int) date('n');

        foreach ($experience as $row) {
            if ($row['start_date']) {
                $start = $this->monthIndex($row['start_date']);
                $end   = $row['is_current_company'] || !$row['end_date'] ? $now : $this->monthIndex($row['end_date']);
                if (!$row['is_current_company'] && !$row['end_date']) {
                    $end = $start;
                }
                if ($start <= min($end, $now)) {
                    $ranges[] = [$start, min($end, $now)];
                    $found = true;
                }
            } elseif ($row['total_experience'] !== null) {
                $years += $row['total_experience'];
                $found = true;
            }
        }

        if (!$found) {
            return null;
        }

        sort($ranges);
        $months = 0;
        $last   = null;
        foreach ($ranges as $r) {
            if ($last === null || $r[0] > $last) {
                $months += $r[1] - $r[0] + 1;
                $last = $r[1];
            } elseif ($r[1] > $last) {
                $months += $r[1] - $last;
                $last = $r[1];
            }
        }

        return round($years + $months / 12, 1);
    }

    private function monthIndex($month)
    {
        return (int) substr($month, 0, 4) * 12 + (int) substr($month, 5, 2);
    }

    private function experienceRange($experience, $total)
    {
        if (strtolower(trim((string) $experience)) === 'no') {
            return 'fresher';
        }
        if ($total === null || $total === '' || !is_numeric($total)) {
            return '';
        }

        $total = (float) $total;
        if ($total < 1)  return '0-1';
        if ($total < 2)  return '1-2';
        if ($total < 3)  return '2-3';
        if ($total < 5)  return '3-5';
        if ($total < 8)  return '5-8';
        if ($total < 10) return '8-10';
        return '10+';
    }

    private function previousCompany($experience, $currentCompany)
    {
        foreach ($experience as $row) {
            if ($row['company_name'] && $row['company_name'] !== $currentCompany) {
                return $row['company_name'];
            }
        }
        return null;
    }

    private function educationType($degree)
    {
        $d = strtolower($degree);

        if (preg_match('/post\s*grad|\bpg\b|master|\bmba\b|\bmca\b|\bm\.?\s?tech\b|\bm\.?\s?sc\b|\bm\.?\s?com\b|\bm\.?\s?a\b|\bm\.?\s?e\b/', $d)) {
            return 'post graduate';
        }
        if (strpos($d, 'diploma') !== false) {
            return 'diploma';
        }
        if (preg_match('/bachelor|graduat|\bb[\.\-]?\s?tech\b|\bb\.?\s?e\b|\bbca\b|\bbba\b|\bb\.?\s?sc\b|\bb\.?\s?com\b|\bb\.?\s?a\b/', $d)) {
            return 'graduate';
        }
        if (preg_match('/\b12(th)?\b|\bxii\b|hsc|intermediate|higher\s+secondary/', $d)) {
            return '12th';
        }
        if (preg_match('/\b10(th)?\b|\bx\b|ssc|matric|high\s+school|secondary/', $d)) {
            return '10th';
        }
        return null;
    }

    private function addressParts($address)
    {
        $out = [];
        if (!$address) {
            return $out;
        }

        if (preg_match('/(?<!\d)[1-9]\d{5}(?!\d)/', $address, $m)) {
            $out['pin_code'] = $m[0];
        }

        $states = [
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
            'Chandigarh',
            'Puducherry',
        ];

        $parts = array_values(array_filter(array_map('trim', explode(',', preg_replace('/[1-9]\d{5}/', '', $address)))));
        $state = null;
        foreach ($states as $s) {
            if (preg_match('/\b' . preg_quote($s, '/') . '\b/i', $address)) {
                $state = $s;
                break;
            }
        }

        $city = null;
        if ($state) {
            $out['state']   = $state;
            $out['country'] = 'India';

            // Peeche se dekho: "New Delhi, Delhi" me city "New Delhi" hai
            foreach (array_reverse($parts, true) as $i => $part) {
                if (stripos($part, $state) === false) {
                    continue;
                }
                $rest = trim(str_ireplace($state, '', $part), " -");
                $city = $rest !== '' ? $rest : ($parts[$i - 1] ?? null);
                break;
            }
        } elseif (preg_match('/\bindia\b/i', $address)) {
            $out['country'] = 'India';
        }

        if ($city && !preg_match('/\d/', $city) && mb_strlen($city) <= 40 && strcasecmp($city, 'India') !== 0) {
            $out['city'] = ucwords(strtolower($city));
            $out['current_location'] = $out['city'];
        }

        return $out;
    }

    private function skillsList($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : explode(',', $value);
        }

        $list = [];
        foreach ((array) $value as $item) {
            $item = is_array($item) ? ($item['name'] ?? '') : $item;
            $item = $this->cleanText($item);
            if ($item && !in_array(strtolower($item), array_map('strtolower', $list), true)) {
                $list[] = $item;
            }
        }
        return $list;
    }

    private function decodeList($value)
    {
        if (is_array($value)) {
            return $value;
        }
        $list = json_decode((string) $value, true);
        return is_array($list) ? $list : [];
    }

    private function jsonList($list)
    {
        return json_encode(array_values($list), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // ---------- Link id encrypt / decrypt ----------
    public static function enc($id)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);
        $raw = openssl_encrypt((string) $id, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    private function dec($enc)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);

        $b = strtr($enc, '-_', '+/');
        $b .= str_repeat('=', (4 - strlen($b) % 4) % 4);

        $id = openssl_decrypt(base64_decode($b, true) ?: '', 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);

        if ($id === false || !ctype_digit($id)) {
            abort(404);
        }
        return $id;
    }

    private function touchCandidateModel($id)
    {
        if ($c = Candidate::find($id)) {
            $c->save();
        }
    }
}
