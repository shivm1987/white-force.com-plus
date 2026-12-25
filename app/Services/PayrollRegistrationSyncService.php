<?php

namespace App\Services;

use App\Models\Pipeline;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayrollRegistrationSyncService
{
    /**
     * API base endpoint to retrieve registration code by Aadhaar
     *
     * @var string
     */
    protected $apiUrl = 'https://whiteforcepayroll.com/admin/api/get-regcode-by-aadhar';

    /**
     * Clean Aadhaar number (digits only, validate minimum 10 digits)
     *
     * @param string|null $raw
     * @return string|null
     */
    public function cleanAadhar($raw)
    {
        if (empty($raw)) {
            return null;
        }
        $digits = preg_replace('/[^0-9]/', '', (string) $raw);
        return (strlen($digits) >= 10) ? $digits : null;
    }

    /**
     * Fetch Registration Code from Payroll API by Aadhaar number
     *
     * @param string $aadhar
     * @return array
     */
    public function fetchRegCodeByAadhar($aadhar)
    {
        $cleanAadhar = $this->cleanAadhar($aadhar);
        if (!$cleanAadhar) {
            return [
                'success' => false,
                'message' => 'Invalid or missing Aadhaar number.',
                'regcode' => null
            ];
        }

        try {
            $response = Http::withoutVerifying()
                ->timeout(8)
                ->get($this->apiUrl, ['aadhar' => $cleanAadhar]);

            if ($response->status() === 200) {
                $data = $response->json();
                $regCode = $data['user_regcode'] ?? ($data['data']['user_regcode'] ?? null);

                if (!empty($regCode)) {
                    return [
                        'success' => true,
                        'regcode' => strtoupper(trim($regCode)),
                        'name' => $data['name'] ?? ($data['data']['name'] ?? null),
                        'message' => 'Registration code found.',
                        'data' => $data['data'] ?? null
                    ];
                }
            }

            return [
                'success' => false,
                'message' => 'Candidate registration code not found in payroll system.',
                'regcode' => null
            ];
        } catch (\Exception $e) {
            Log::warning("PayrollRegistrationSyncService Error for Aadhaar {$cleanAadhar}: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to connect to Payroll API: ' . $e->getMessage(),
                'regcode' => null
            ];
        }
    }

    /**
     * Sync a single Pipeline record with Payroll API
     *
     * @param Pipeline $pipeline
     * @param bool $force
     * @return array
     */
    public function syncPipelineRecord(Pipeline $pipeline, $force = false)
    {
        if (!$force && !empty($pipeline->registration_code)) {
            return [
                'success' => true,
                'status' => 'already_has_code',
                'regcode' => $pipeline->registration_code,
                'message' => 'Registration code already exists.'
            ];
        }

        $candidate = $pipeline->candidate;
        if (!$candidate || empty($candidate->aadhar_card)) {
            return [
                'success' => false,
                'status' => 'missing_aadhar',
                'regcode' => null,
                'message' => 'Candidate does not have an Aadhaar card number in ATS.'
            ];
        }

        $res = $this->fetchRegCodeByAadhar($candidate->aadhar_card);
        if ($res['success'] && !empty($res['regcode'])) {
            $cleanCode = strtoupper(trim($res['regcode']));
            $pipeline->registration_code = $cleanCode;
            $pipeline->save();

            return [
                'success' => true,
                'status' => 'updated',
                'regcode' => $cleanCode,
                'candidate_name' => $candidate->name,
                'message' => "Registration code updated to {$cleanCode}."
            ];
        }

        return [
            'success' => false,
            'status' => 'not_found',
            'regcode' => null,
            'message' => $res['message']
        ];
    }

    /**
     * Sync pending offrole joined candidates in bulk
     *
     * @param int $limit
     * @param string|null $fromDate
     * @param string|null $toDate
     * @param int|array|null $createdBy
     * @return array
     */
    public function syncPendingCandidates($limit = 100, $fromDate = '2026-10-01', $toDate = null, $createdBy = null)
    {
        $query = Pipeline::with(['candidate'])
            ->where('software_category', 'offrole')
            ->where(function ($q) {
                $q->where('stage', 'joined')
                  ->orWhere('is_joined', 1);
            })
            ->where(function ($q) {
                $q->whereNull('registration_code')
                  ->orWhere('registration_code', '');
            })
            ->whereHas('candidate', function ($q) {
                $q->whereNotNull('aadhar_card')
                  ->where('aadhar_card', '!=', '');
            });

        if (!empty($fromDate) && !empty($toDate)) {
            $query->where(function ($q) use ($fromDate, $toDate) {
                $q->where(function ($sub) use ($fromDate, $toDate) {
                    $sub->whereNotNull('joining_date')
                        ->whereDate('joining_date', '>=', $fromDate)
                        ->whereDate('joining_date', '<=', $toDate);
                })->orWhere(function ($sub) use ($fromDate, $toDate) {
                    $sub->whereNull('joining_date')
                        ->whereDate('created_at', '>=', $fromDate)
                        ->whereDate('created_at', '<=', $toDate);
                });
            });
        } elseif (!empty($fromDate)) {
            $query->where(function ($q) use ($fromDate) {
                $q->where(function ($sub) use ($fromDate) {
                    $sub->whereNotNull('joining_date')
                        ->whereDate('joining_date', '>=', $fromDate);
                })->orWhere(function ($sub) use ($fromDate) {
                    $sub->whereNull('joining_date')
                        ->whereDate('created_at', '>=', $fromDate);
                });
            });
        }

        if (!empty($createdBy)) {
            if (is_array($createdBy)) {
                $query->whereIn('created_by', $createdBy);
            } else {
                $query->where('created_by', $createdBy);
            }
        }

        $candidates = $query->orderBy('joining_date', 'desc')->orderBy('id', 'desc')->limit($limit)->get();

        $updatedCount = 0;
        $notFoundCount = 0;
        $failedCount = 0;
        $updatedItems = [];

        foreach ($candidates as $pipeline) {
            $res = $this->syncPipelineRecord($pipeline);
            if ($res['success'] && ($res['status'] ?? '') === 'updated') {
                $updatedCount++;
                $updatedItems[] = [
                    'pipeline_id' => $pipeline->id,
                    'candidate_id' => $pipeline->candidate_id,
                    'candidate_name' => $pipeline->candidate->name ?? 'Candidate',
                    'aadhar' => $pipeline->candidate->aadhar_card ?? '',
                    'regcode' => $res['regcode']
                ];
            } elseif (($res['status'] ?? '') === 'not_found') {
                $notFoundCount++;
            } else {
                $failedCount++;
            }
        }

        return [
            'total_checked' => count($candidates),
            'updated_count' => $updatedCount,
            'not_found_count' => $notFoundCount,
            'failed_count' => $failedCount,
            'updated_items' => $updatedItems,
        ];
    }
}
