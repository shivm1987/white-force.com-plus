<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class InternshipApiController extends Controller
{
    const TABLE = 'internships';
    const COMPANY_TABLE = 'internship_companies';
    const MAX_ITEMS = 100;

    const COLUMNS = [
        'url'             => 'string',
        'apply_path'      => 'string',
        'apply_url'       => 'string',
        'title'           => 'string',
        'category'        => 'string',
        'locations'       => 'json',
        'is_remote'       => 'bool',
        'stipend_min'     => 'int',
        'stipend_max'     => 'int',
        'stipend_period'  => 'string',
        'stipend_raw'     => 'string',
        'duration_months' => 'int',
        'duration_raw'    => 'string',
        'start_date_raw'  => 'string',
        'apply_by'        => 'string',
        'description'     => 'string',
        'skills'          => 'json',
        'perks'           => 'json',
        'tags'            => 'json',
        'openings'        => 'int',
        'detail_fetched'  => 'bool',
        'posted_at'       => 'datetime',
        'first_seen_at'   => 'datetime',
        'last_seen_at'    => 'datetime',
        'status'          => 'string',
        'dedupe_hash'     => 'string',
        'raw_data'        => 'json',
    ];

    const TRUNCATE = [
        'title'          => 300,
        'category'       => 150,
        'stipend_raw'    => 200,
        'duration_raw'   => 100,
        'start_date_raw' => 100,
    ];

    const REQUIRED_ON_CREATE = ['url', 'apply_path', 'title', 'company', 'is_remote'];

    public function bulk(Request $request)
    {
        if (!$this->authorized($request)) {
            return $this->unauthorized();
        }

        $body = json_decode($request->getContent(), true);

        if (!is_array($body)) {
            return $this->badRequest($request, 'Malformed JSON body.');
        }

        $items = $body['items'] ?? null;

        if (!is_array($items) || !$items || array_keys($items) !== range(0, count($items) - 1)) {
            return $this->badRequest($request, '"items" must be an array of 1 to ' . self::MAX_ITEMS . ' internships.');
        }

        if (count($items) > self::MAX_ITEMS) {
            return $this->badRequest($request, 'Maximum ' . self::MAX_ITEMS . ' items are allowed per request.');
        }

        $counts = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'error' => 0];
        $results = [];
        $serverErrors = 0;

        foreach ($items as $item) {
            list($result, $httpCode) = $this->process($item);
            $counts[$result['result']]++;
            $serverErrors += $httpCode === 500 ? 1 : 0;
            $results[] = $result;
        }

        // Nothing could be saved because of our side (e.g. DB down): 500 makes the crawler retry.
        $status = $serverErrors === count($items) ? 500 : 200;

        return response()->json([
            'created'   => $counts['created'],
            'updated'   => $counts['updated'],
            'unchanged' => $counts['unchanged'],
            'failed'    => $counts['error'],
            'results'   => $results,
        ], $status);
    }

    /** POST /api/internships */
    public function store(Request $request)
    {
        if (!$this->authorized($request)) {
            return $this->unauthorized();
        }
        $item = json_decode($request->getContent(), true);
        if (!is_array($item)) {
            return $this->badRequest($request, 'Malformed JSON body.');
        }
        list($result, $httpCode) = $this->process($item);
        return response()->json($result, $httpCode);
    }

    /** GET /api/internships?source=internshala&external_id=3344541 */
    public function show(Request $request)
    {
        if (!$this->authorized($request)) {
            return $this->unauthorized();
        }

        $validator = Validator::make($request->query(), [
            'source'      => 'required|string|max:50',
            'external_id' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['detail' => implode(' ', $validator->errors()->all())], 400);
        }

        $row = $this->find($request->query('source'), $request->query('external_id'));

        if (!$row) {
            return response()->json(['exists' => false]);
        }

        return response()->json([
            'exists'         => true,
            'id'             => $row->id,
            'title'          => $row->title,
            'status'         => $row->status,
            'detail_fetched' => (bool) $row->detail_fetched,
            'last_seen_at'   => Carbon::parse($row->last_seen_at)->toIso8601String(),
        ]);
    }

    /** Saves one item and never throws, so one bad record cannot fail the batch. */
    private function process($item)
    {
        $externalId = is_array($item) ? ($item['external_id'] ?? null) : null;

        try {
            $saved = $this->upsert($item);
        } catch (\Throwable $e) {
            Log::error('Internship API: save failed', ['error' => $e->getMessage(), 'item' => $item]);

            return [[
                'external_id' => $externalId,
                'result'      => 'error',
                'detail'      => 'Server error while saving this record.',
            ], 500];
        }

        if (isset($saved['detail'])) {
            Log::warning('Internship API: item rejected', ['detail' => $saved['detail'], 'item' => $item]);

            return [[
                'external_id' => $externalId,
                'result'      => 'error',
                'detail'      => $saved['detail'],
            ], 422];
        }

        return [[
            'external_id' => (string) $externalId,
            'result'      => $saved['result'],
            'id'          => $saved['id'],
        ], $saved['result'] === 'created' ? 201 : 200];
    }

    private function upsert($item, $retry = true)
    {
        if (!is_array($item)) {
            return ['detail' => 'Each item must be a JSON object.'];
        }

        $item = $this->clean($item);
        $validator = Validator::make($item, $this->rules());

        if ($validator->fails()) {
            return ['detail' => implode(' ', $validator->errors()->all())];
        }

        $existing = $this->find($item['source'], $item['external_id']);

        if (!$existing) {
            $missing = array_diff(self::REQUIRED_ON_CREATE, array_keys($item));

            if ($missing) {
                return ['detail' => 'Record does not exist yet, so these fields are required: ' . implode(', ', $missing) . '.'];
            }
        }

        // Only the fields present in the request
        $row = [];
        foreach (self::COLUMNS as $field => $type) {
            if (array_key_exists($field, $item)) {
                $row[$field] = $this->toDb($type, $item[$field]);
            }
        }

        if (isset($item['company'])) {
            $row['company_id'] = $this->companyId($item['company']);
        }

        $now = now()->format('Y-m-d H:i:s');

        if ($existing) {
            unset($row['first_seen_at']); // set once, on insert

            $changes = [];
            foreach ($row as $field => $value) {
                if (!$this->same(self::COLUMNS[$field] ?? 'int', $existing->$field, $value)) {
                    $changes[$field] = $value;
                }
            }

            if (!$changes) {
                return ['result' => 'unchanged', 'id' => $existing->id];
            }

            DB::table(self::TABLE)->where('id', $existing->id)->update($changes + ['updated_at' => $now]);

            return ['result' => 'updated', 'id' => $existing->id];
        }

        try {
            $id = DB::table(self::TABLE)->insertGetId($row + [
                'source'        => $item['source'],
                'external_id'   => $item['external_id'],
                'first_seen_at' => $row['last_seen_at'],
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        } catch (QueryException $e) {
            // A parallel request inserted the same record first: run again as an update.
            if ($retry && ($e->errorInfo[1] ?? null) == 1062) {
                return $this->upsert($item, false);
            }
            throw $e;
        }

        return ['result' => 'created', 'id' => $id];
    }

    private function find($source, $externalId)
    {
        return DB::table(self::TABLE)
            ->where('source', $source)
            ->where('external_id', $externalId)
            ->first();
    }

    /** Find or create by normalized_name. The logo is filled only while it is empty. */
    private function companyId(array $company)
    {
        $logo = $company['logo_url'] ?? null;
        $query = DB::table(self::COMPANY_TABLE)->where('normalized_name', $company['normalized_name']);
        $row = (clone $query)->first();

        if (!$row) {
            DB::table(self::COMPANY_TABLE)->insertOrIgnore([
                'name'            => $company['name'],
                'normalized_name' => $company['normalized_name'],
                'logo_url'        => $logo,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
            $row = (clone $query)->first();
        }

        if ($logo && !$row->logo_url) {
            DB::table(self::COMPANY_TABLE)->where('id', $row->id)->update(['logo_url' => $logo, 'updated_at' => now()]);
        }

        return $row->id;
    }

    private function clean(array $item)
    {
        foreach ($item as $field => $value) {
            $item[$field] = $this->cleanText($value, self::TRUNCATE[$field] ?? null);
        }
        if (isset($item['external_id']) && is_int($item['external_id'])) {
            $item['external_id'] = (string) $item['external_id'];
        }

        if (isset($item['company']) && is_array($item['company'])) {
            foreach (['name' => 255, 'normalized_name' => 255, 'logo_url' => null] as $field => $max) {
                $item['company'][$field] = $this->cleanText($item['company'][$field] ?? null, $max);
            }
            if (is_string($item['company']['logo_url']) && mb_strlen($item['company']['logo_url']) > 500) {
                $item['company']['logo_url'] = null;
            }
        }

        foreach (['title', 'posted_at', 'first_seen_at'] as $field) {
            if (!isset($item[$field])) {
                unset($item[$field]);
            }
        }
        if (array_key_exists('status', $item) && $item['status'] === null) {
            $item['status'] = 'active';
        }
        if (array_key_exists('detail_fetched', $item) && $item['detail_fetched'] === null) {
            $item['detail_fetched'] = false;
        }
        return $item;
    }

    private function cleanText($value, $max = null)
    {
        if (!is_string($value)) {
            return $value;
        }
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        return $max ? mb_substr($value, 0, $max) : $value;
    }

    private function rules()
    {
        $isoDateTime = 'regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2}(\.\d+)?)?(Z|[+-]\d{2}:?\d{2})?$/';
        $int = 'nullable|integer|max:2147483647|min:';

        return [
            'source'                  => 'required|string|max:50',
            'external_id'             => 'required|string|max:100',
            'url'                     => 'sometimes|required|string|max:700',
            'apply_path'              => 'sometimes|required|string|max:700',
            'apply_url'               => 'nullable|string|max:800',
            'title'                   => 'sometimes|required|string',
            'company'                 => 'sometimes|required|array',
            'company.name'            => 'required_with:company|string',
            'company.normalized_name' => 'required_with:company|string',
            'company.logo_url'        => 'nullable|string',
            'category'                => 'nullable|string',
            'locations'               => 'nullable|array',
            'locations.*'             => 'string',
            'is_remote'               => 'sometimes|required|boolean',
            'stipend_min'             => $int . '0',
            'stipend_max'             => $int . '0',
            'stipend_period'          => 'nullable|in:month,week,year,lump_sum,unpaid,performance',
            'stipend_raw'             => 'nullable|string',
            'duration_months'         => $int . '1',
            'duration_raw'            => 'nullable|string',
            'start_date_raw' => 'nullable|string|max:100',
            'apply_by'                => 'nullable|date_format:Y-m-d',
            'description'             => 'nullable|string',
            'skills'                  => 'nullable|array',
            'skills.*'                => 'string',
            'perks'                   => 'nullable|array',
            'perks.*'                 => 'string',
            'tags'                    => 'nullable|array',
            'tags.*'                  => 'string',
            'openings'                => $int . '0',
            'detail_fetched'          => 'boolean',
            'posted_at'               => ['bail', 'string', $isoDateTime, 'date'],
            'first_seen_at'           => ['bail', 'string', $isoDateTime, 'date'],
            'last_seen_at'            => ['bail', 'required', 'string', $isoDateTime, 'date'],
            'status'                  => 'in:active,expired',
            'dedupe_hash'             => 'nullable|string|size:32',
            'raw_data'                => 'nullable|array',
        ];
    }

    private function toDb($type, $value)
    {
        if ($value === null) {
            return null;
        }

        switch ($type) {
            case 'int':
            case 'bool':
                return (int) $value;
            case 'json':
                return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            case 'datetime':
                return Carbon::parse($value)->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s');
            default:
                return $value;
        }
    }

    private function same($type, $old, $new)
    {
        if ($old === null || $new === null) {
            return $old === $new;
        }

        if ($type === 'json') {
            return json_decode($old, true) === json_decode($new, true);
        }

        return (string) $old === (string) $new;
    }

    private function authorized(Request $request)
    {
        $token = (string) config('services.internship.api_key');
        return $token !== '' && hash_equals($token, (string) $request->header('X-API-TOKEN'));
    }

    private function unauthorized()
    {
        return response()->json(['detail' => 'Missing or invalid X-API-TOKEN.'], 401);
    }

    private function badRequest(Request $request, $detail)
    {
        Log::warning('Internship API: bad request', [
            'detail' => $detail,
            'body'   => mb_strcut($request->getContent(), 0, 5000),
        ]);

        return response()->json(['detail' => $detail], 400);
    }


    public function internshipData(Request $request)
    {
        try {
            $internships = DB::table('internships')->orderBy('id', 'desc')->paginate(20);
            return response()->json([
                'status' => true,
                'message' => 'Internship data fetched successfully.',
                'data' => $internships->items(),
                'pagination' => [
                    'current_page' => $internships->currentPage(),
                    'per_page' => $internships->perPage(),
                    'total' => $internships->total(),
                    'last_page' => $internships->lastPage(),
                ]
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
