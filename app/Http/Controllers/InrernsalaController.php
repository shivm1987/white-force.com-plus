<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class InrernsalaController extends Controller
{
    public function internsalaStore(Request $request)
    {
        $apiKey = config('services.internsala.api_key');

        if (!$apiKey || !hash_equals($apiKey, (string) $request->header('X-API-KEY'))) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized API access.'
            ], 401);
        }

        // Validate Request
        // Normalize company & is_remote before validation
        $company = $request->input('company');
        if (is_string($company)) {
            $decoded = json_decode($company, true);
            $request->merge([
                'company' => is_array($decoded) ? $decoded : ['name' => trim($company)],
            ]);
        }

        $isRemote = $request->input('is_remote');
        if (is_string($isRemote)) {
            $request->merge([
                'is_remote' => filter_var($isRemote, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            ]);
        }

        // Validate Request
        $validator = Validator::make($request->all(), [
            'source' => 'required|string|max:50',
            'external_id' => 'required|string|max:100',
            'url' => 'required|string|max:700',
            'apply_path' => 'required|string|max:700',
            'apply_url' => 'nullable|string|max:800',
            'title' => 'required|string|max:300',
            'company' => 'required|array',
            'category' => 'nullable|string|max:150',
            'locations' => 'nullable|array',
            'locations.*' => 'string',
            'is_remote' => 'required|boolean',
            'stipend_min' => 'nullable|integer|min:0',
            'stipend_max' => 'nullable|integer|min:0',
            'stipend_period' => 'nullable|in:month,week,year,lump_sum,unpaid,performance',
            'stipend_raw' => 'nullable|string|max:200',
            'duration_months' => 'nullable|integer|min:1',
            'duration_raw' => 'nullable|string|max:100',
            'start_date_raw' => 'nullable|string|max:100',
            'apply_by' => 'nullable|date_format:Y-m-d',
            'description' => 'nullable|string',
            'skills' => 'nullable|array',
            'skills.*' => 'string',
            'perks' => 'nullable|array',
            'perks.*' => 'string',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
            'openings' => 'nullable|integer|min:0',
            'detail_fetched' => 'nullable|boolean',
            'posted_at' => 'nullable|date',
            'first_seen_at' => 'nullable|date',
            'last_seen_at' => 'nullable|date',
            'status' => 'nullable|in:active,expired',
            'dedupe_hash' => 'nullable|string|size:32',
            'raw_data' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $now = now();
            $data = $validator->validated();
            foreach (['company', 'locations', 'skills', 'perks', 'tags', 'raw_data'] as $field) {
                if (array_key_exists($field, $data)) {
                    $data[$field] = json_encode(
                        $data[$field],
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    );
                }
            }

            if (empty($data['dedupe_hash'])) {
                $data['dedupe_hash'] = md5(
                    strtolower(trim($data['title'])) . '|' .
                        strtolower(trim($request->input('company.name', '')))
                );
            }

            $data['first_seen_at'] = $now;
            $data['last_seen_at'] = $now;
            $data['status'] = $data['status'] ?? 'active';
            $data['is_remote'] = $data['is_remote'] ?? false;
            $data['detail_fetched'] = $data['detail_fetched'] ?? false;
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            // Insert or Update
            DB::table('internsala')->upsert(
                [$data],
                ['source', 'external_id'],
                array_values(array_diff(
                    array_keys($data),
                    ['source', 'external_id', 'first_seen_at', 'created_at']
                ))
            );
            $internship = DB::table('internsala')
                ->where('source', $data['source'])
                ->where('external_id', $data['external_id'])
                ->first();
            return response()->json([
                'status' => true,
                'message' => 'Internship saved successfully.',
                'data' => $internship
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
