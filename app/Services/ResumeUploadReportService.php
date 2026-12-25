<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\TempBulkParsedResume;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Bulk resume upload report for Candidates Master.
 *
 * Every row of temp_bulk_parsed_resume is one upload attempt. The parser marks a
 * resume whose candidate already existed as status 1 with an "Already ..." message,
 * so "success" is split here: only uploads that created a new candidate count as New.
 */
class ResumeUploadReportService
{
    const RESULT_SQL = "CASE
        WHEN t.status IN (0, 3) THEN 'pending'
        WHEN t.error_message LIKE '%already%' OR t.error_message LIKE '%duplicate%' OR t.error_message LIKE '%candidate updated%' THEN 'existing'
        WHEN t.status = 1 AND c.id IS NOT NULL THEN 'new'
        ELSE 'failed'
    END";

    const RESULTS = [
        'new'      => 'New Candidate Added',
        'existing' => 'Already Existed',
        'failed'   => 'Failed',
        'pending'  => 'Pending',
    ];

    // Same fields as calculateCandidateDataPercentage(), read from an already loaded candidate
    const SCORE_FIELDS = [
        'name' => 'Name', 'mobile' => 'Mobile', 'email' => 'Email', 'skills' => 'Skills',
        'experience' => 'Experience', 'education' => 'Education', 'location' => 'Location',
        'designation_company' => 'Designation / Company', 'dob_gender' => 'DOB / Gender',
        'languages' => 'Languages', 'resume_file' => 'Resume File',
    ];

    public $from;
    public $to;
    public $hasUploadType;
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->from = $request->filled('from_date') ? Carbon::parse($request->from_date)->startOfDay() : null;
        $this->to = $request->filled('to_date') ? Carbon::parse($request->to_date)->endOfDay() : null;
        $this->hasUploadType = Schema::hasColumn('temp_bulk_parsed_resume', 'upload_type');
    }

    public static function isAdmin(): bool
    {
        return Auth::user()->role == 'admin';
    }

    /** Filters shared by the summary, the breakdowns and the list (everything except the result filter). */
    protected function baseQuery()
    {
        $q = DB::table('temp_bulk_parsed_resume as t')->leftJoin('candidates as c', 'c.id', '=', 't.candidate_id');

        if ($this->from) {
            $q->where('t.created_at', '>=', $this->from);
        }
        if ($this->to) {
            $q->where('t.created_at', '<=', $this->to);
        }
        if (!self::isAdmin()) {
            $q->where('t.uploaded_by', Auth::id());
        } elseif ($this->request->filled('uploaded_by')) {
            $q->where('t.uploaded_by', $this->request->uploaded_by);
        }
        if ($this->hasUploadType && $this->request->filled('type')) {
            $q->where('t.upload_type', $this->request->type);
        }
        if ($this->request->filled('search')) {
            $term = '%' . trim($this->request->search) . '%';
            $q->where(function ($sq) use ($term) {
                $sq->where('t.file_name', 'like', $term)
                    ->orWhere('c.name', 'like', $term)
                    ->orWhere('c.mobile', 'like', $term)
                    ->orWhere('c.email', 'like', $term);
            });
        }
        return $q;
    }

    public function summary(): array
    {
        $counts = $this->baseQuery()
            ->selectRaw(self::RESULT_SQL . ' as result, COUNT(*) as total')
            ->groupBy('result')
            ->pluck('total', 'result');

        $summary = ['total' => 0];
        foreach (array_keys(self::RESULTS) as $key) {
            $summary[$key] = (int) ($counts[$key] ?? 0);
            $summary['total'] += $summary[$key];
        }
        $processed = $summary['new'] + $summary['existing'] + $summary['failed'];
        $summary['processed'] = $processed;
        $summary['new_rate'] = $processed ? round($summary['new'] * 100 / $processed, 1) : 0;
        return $summary;
    }

    public function uploaderBreakdown(): array
    {
        $rows = $this->baseQuery()
            ->selectRaw('t.uploaded_by as uid, ' . self::RESULT_SQL . ' as result, COUNT(*) as total, MAX(t.created_at) as last_at')
            ->groupBy('uid', 'result')
            ->get();

        $names = User::whereIn('id', $rows->pluck('uid')->filter()->unique())->pluck('name', 'id');
        $result = [];
        foreach ($rows as $row) {
            $uid = (int) $row->uid;
            if (!isset($result[$uid])) {
                $result[$uid] = ['name' => $names[$uid] ?? 'System', 'total' => 0, 'new' => 0, 'existing' => 0, 'failed' => 0, 'pending' => 0, 'last_at' => null];
            }
            $result[$uid][$row->result] += (int) $row->total;
            $result[$uid]['total'] += (int) $row->total;
            $result[$uid]['last_at'] = max($result[$uid]['last_at'], $row->last_at);
        }
        uasort($result, function ($a, $b) {
            return $b['new'] <=> $a['new'] ?: $b['total'] <=> $a['total'];
        });
        return $result;
    }

    public function failureReasons(): array
    {
        $rows = $this->baseQuery()
            ->whereRaw(self::RESULT_SQL . " = 'failed'")
            ->selectRaw("COALESCE(NULLIF(TRIM(t.error_message), ''), '') as msg, t.status as status, COUNT(*) as total")
            ->groupBy('msg', 'status')
            ->get();

        $reasons = [];
        foreach ($rows as $row) {
            $label = self::failureReason($row->msg, (int) $row->status);
            $reasons[$label] = ($reasons[$label] ?? 0) + (int) $row->total;
        }
        arsort($reasons);
        return $reasons;
    }

    public function rows()
    {
        $q = $this->baseQuery()->select('t.*', DB::raw(self::RESULT_SQL . ' as result'));
        if (array_key_exists($this->request->result, self::RESULTS)) {
            $q->whereRaw(self::RESULT_SQL . ' = ?', [$this->request->result]);
        }
        $page = $q->orderByDesc('t.id')->paginate(25)->withQueryString();

        $candidates = Candidate::whereIn('id', $page->pluck('candidate_id')->filter()->unique())->get()->keyBy('id');
        $userIds = $page->pluck('uploaded_by')->merge($candidates->pluck('created_by'))->filter()->unique();
        $users = User::whereIn('id', $userIds)->pluck('name', 'id');

        $page->getCollection()->transform(function ($row) use ($candidates, $users) {
            $candidate = $row->candidate_id ? $candidates->get($row->candidate_id) : null;
            $parsed = self::parsedData($row->response);

            $row->uploader_name = $users[$row->uploaded_by] ?? 'System';
            $row->candidate = $candidate;
            $row->display_name = $candidate->name ?? ($parsed['name'] ?? ($parsed['full_name'] ?? self::nameFromFile($row->file_name)));
            $row->reason = $this->reason($row, $candidate, $parsed, $users);
            $row->score = $candidate ? self::profileScore($candidate) : null;
            return $row;
        });

        return $page;
    }

    public function uploaders()
    {
        if (!self::isAdmin()) {
            return User::where('id', Auth::id())->pluck('name', 'id');
        }
        $ids = DB::table('temp_bulk_parsed_resume')->distinct()->pluck('uploaded_by')->filter();
        return User::whereIn('id', $ids)->orderBy('name')->pluck('name', 'id');
    }

    /** Human readable reason for the row's result. */
    protected function reason($row, $candidate, array $parsed, $users): array
    {
        switch ($row->result) {
            case 'new':
                return ['text' => 'New profile created in candidates table (ID #' . $row->candidate_id . ').', 'detail' => null];

            case 'existing':
                if (!$candidate) {
                    return ['text' => 'Parser flagged it as a duplicate, but no matching candidate was found.', 'detail' => $row->error_message];
                }
                $match = self::matchedOn($candidate, $parsed);
                $source = $candidate->added_by_type === 'naukri_import' ? 'Naukri Excel Import'
                    : ($candidate->added_by_type === 'jobhai_import' ? 'Job Hai Excel Import'
                    : ($candidate->added_by_type === 'apna_import' ? 'Apna Excel Import'
                    : ($candidate->added_from === 'parser' ? 'an earlier resume upload' : ($candidate->source ?: ($candidate->added_from ?: 'ATS')))));
                return [
                    'text' => 'Already in database' . ($match ? ' (same ' . $match . ')' : '') . ' — Candidate #' . $candidate->id . '. No new profile created; parsed resume data was attached to it.',
                    'detail' => 'Existing since ' . optional($candidate->created_at)->format('d M Y') . ' via ' . $source
                        . (!empty($users[$candidate->created_by]) ? ', added by ' . $users[$candidate->created_by] : ''),
                ];

            case 'pending':
                $age = Carbon::parse($row->created_at);
                $stuck = $age->lt(now()->subMinutes(30));
                return [
                    'text' => $row->status == 3 ? 'Queued for the AI parser.' : 'Waiting for the AI parser result.',
                    'detail' => $stuck ? 'Waiting since ' . $age->diffForHumans() . ' — the background job will retry it.' : null,
                ];

            default:
                return ['text' => self::failureReason((string) $row->error_message, (int) $row->status), 'detail' => $row->error_message ?: null];
        }
    }

    public static function failureReason(string $message, int $status): string
    {
        $m = strtolower($message);
        if ($m === '' && $status == 1) {
            return 'Parsed, but the created candidate is missing from the candidates table';
        }
        if ($m === '' || str_contains($m, 'parsing failed') || str_contains($m, 'could not process')) {
            return 'AI parser could not read this resume';
        }
        if (str_contains($m, 'could not extract') || str_contains($m, 'missing')) {
            return 'No name, email or mobile found in the resume';
        }
        if (str_contains($m, 'file not found')) {
            return 'Resume file not found on server';
        }
        if (str_contains($m, 'batch_id') || str_contains($m, 'initiate')) {
            return 'Could not send the resume to the AI parser';
        }
        if (str_contains($m, 'database error')) {
            return 'Parsed, but saving the candidate failed (database error)';
        }
        return ucfirst($message);
    }

    protected static function parsedData($response): array
    {
        $decoded = json_decode((string) $response, true);
        return is_array($decoded['data'] ?? null) ? $decoded['data'] : [];
    }

    protected static function nameFromFile($fileName): string
    {
        return trim(str_replace(['Naukri_', '_', '.pdf', '.PDF'], ['', ' ', '', ''], (string) $fileName));
    }

    protected static function lastTen($mobile): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $mobile);
        return strlen($digits) >= 10 ? substr($digits, -10) : $digits;
    }

    /** The parser matches on mobile first, then email. */
    protected static function matchedOn($candidate, array $parsed): ?string
    {
        $phone = $parsed['phone'] ?? ($parsed['mobile'] ?? ($parsed['contact_number'] ?? null));
        if ($phone && strlen(self::lastTen($phone)) === 10 && self::lastTen($phone) === self::lastTen($candidate->mobile)) {
            return 'mobile number';
        }
        if (!empty($parsed['email']) && strcasecmp(trim($parsed['email']), trim((string) $candidate->email)) === 0) {
            return 'email';
        }
        return null;
    }

    /** @return array{score:int, missing:string[]} */
    public static function profileScore($candidate): array
    {
        $parsed = is_array($candidate->resume_parser_json) ? $candidate->resume_parser_json : (json_decode((string) $candidate->resume_parser_json, true) ?: []);
        $has = function (...$values) {
            foreach ($values as $v) {
                if (!empty($v)) {
                    return true;
                }
            }
            return false;
        };

        $checks = [
            'name' => $has($candidate->name, $parsed['name'] ?? null, $parsed['full_name'] ?? null),
            'mobile' => $has($candidate->mobile, $parsed['phone'] ?? null, $parsed['mobile'] ?? null),
            'email' => $has($candidate->email, $parsed['email'] ?? null),
            'skills' => $has($candidate->skills, $parsed['skills'] ?? null),
            'experience' => $has($candidate->total_experience, $parsed['total_experience'] ?? null, $parsed['experience'] ?? null),
            'education' => $has($candidate->highest_qualification, $parsed['education'] ?? null),
            'location' => $has($candidate->address, $candidate->current_location, $candidate->city, $parsed['location'] ?? null, $parsed['current_location'] ?? null),
            'designation_company' => $has($candidate->current_company, $candidate->current_title, $parsed['current_company'] ?? null, $parsed['designation'] ?? null),
            'dob_gender' => $has($candidate->date_of_birth, $candidate->gender, $parsed['date_of_birth'] ?? null, $parsed['gender'] ?? null),
            'languages' => $has($candidate->languages, $parsed['languages'] ?? null, $parsed['known_languages'] ?? null),
            'resume_file' => $has($candidate->resume_file),
        ];

        $missing = [];
        foreach ($checks as $key => $ok) {
            if (!$ok) {
                $missing[] = self::SCORE_FIELDS[$key];
            }
        }
        return [
            'score' => (int) round((count($checks) - count($missing)) * 100 / count($checks)),
            'missing' => $missing,
        ];
    }

    public static function scoreGrade(int $score): array
    {
        if ($score >= 80) return ['Excellent', 'is-new'];
        if ($score >= 60) return ['Good', 'is-good'];
        if ($score >= 40) return ['Average', 'is-pending'];
        return ['Poor', 'is-failed'];
    }
}
