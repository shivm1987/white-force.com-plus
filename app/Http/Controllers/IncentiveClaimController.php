<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ClientInvoice;
use App\Models\IncentiveClaim;
use App\Models\IncentiveClaimItem;
use App\Models\IncentiveFormat;
use App\Models\IncentivePayoutLog;
use App\Models\IncentiveSlab;
use App\Models\InvoiceCandidate;
use App\Models\Pipeline;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IncentiveClaimController extends Controller
{
    /**
     * Phase 1: Admin Format, Slab & Hierarchy Manager View
     */
    public function adminFormats(Request $request)
    {
        $adminUser = Auth::user();
        // Strictly use logged-in Admin's software_category
        $softwareCategory = $adminUser->software_category ?? 'onrole';

        $formats = IncentiveFormat::with('slabs')
            ->where('software_category', $softwareCategory)
            ->get();

        // Ensure Monthly Format exists
        $monthlyFormat = $formats->firstWhere('claim_cycle', 'monthly');
        if (!$monthlyFormat) {
            IncentiveFormat::create([
                'name' => ucfirst($softwareCategory) . ' Monthly Incentive Format',
                'department' => str_contains($softwareCategory, 'offrole') ? 'offrole' : 'onrole',
                'software_category' => $softwareCategory,
                'claim_cycle' => 'monthly',
                'description' => 'Dynamic monthly slab configuration for ' . $softwareCategory,
                'is_active' => true,
                'created_by' => $adminUser->id,
            ]);
        }

        // Ensure Quarterly Format exists
        $quarterlyFormat = $formats->firstWhere('claim_cycle', 'quarterly');
        if (!$quarterlyFormat) {
            IncentiveFormat::create([
                'name' => ucfirst($softwareCategory) . ' Quarterly Incentive Format',
                'department' => str_contains($softwareCategory, 'offrole') ? 'offrole' : 'onrole',
                'software_category' => $softwareCategory,
                'claim_cycle' => 'quarterly',
                'description' => 'Dynamic quarterly slab configuration for ' . $softwareCategory,
                'is_active' => true,
                'created_by' => $adminUser->id,
            ]);
        }

        // Re-fetch all formats with slabs
        $formats = IncentiveFormat::with('slabs')
            ->where('software_category', $softwareCategory)
            ->get();

        $recruiters = User::where('software_category', $softwareCategory)
            ->where('is_active', 1)
            ->with(['parent', 'parent.parent'])
            ->get();

        $managers = User::where('software_category', $softwareCategory)
            ->where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        return view('pages.incentive.admin_formats', compact('formats', 'recruiters', 'managers', 'softwareCategory'));
    }


    /**
     * Save or Edit Individual Incentive Slab (Monthly / Quarterly)
     */
    public function saveSlab(Request $request)
    {
        $request->validate([
            'incentive_format_id' => 'required|exists:incentive_formats,id',
            'slab_type' => 'required|in:monthly,quarterly,ctc_range,transfer',
            'min_value' => 'required|numeric|min:0',
            'max_value' => 'required|numeric|min:0',
            'recruiter_payout' => 'required|numeric|min:0',
            'manager_payout' => 'nullable|numeric|min:0',
            'sr_manager_payout' => 'nullable|numeric|min:0',
            'gm_payout' => 'nullable|numeric|min:0',
            'rate_type' => 'required|in:fixed,percentage',
        ]);

        if ($request->filled('slab_id')) {
            $slab = IncentiveSlab::findOrFail($request->slab_id);
        } else {
            $slab = new IncentiveSlab();
            $slab->incentive_format_id = $request->incentive_format_id;
        }

        $slab->slab_type = $request->slab_type;
        $slab->min_value = $request->min_value;
        $slab->max_value = $request->max_value;
        $slab->recruiter_payout = $request->recruiter_payout;
        $slab->manager_payout = $request->manager_payout ?? 0;
        $slab->sr_manager_payout = $request->sr_manager_payout ?? 0;
        $slab->gm_payout = $request->gm_payout ?? 0;
        $slab->rate_type = $request->rate_type;
        $slab->save();

        return redirect()->back()->with('success', 'Incentive Slab saved successfully.');
    }

    /**
     * Delete an Incentive Slab
     */
    public function deleteSlab($id)
    {
        $slab = IncentiveSlab::findOrFail($id);
        $slab->delete();

        return redirect()->back()->with('success', 'Incentive Slab deleted successfully.');
    }

    /**
     * Update Recruiter Hierarchy (Assistant Manager & Senior Manager Assignment)
     */
    public function updateUserHierarchy(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'parent_id' => 'nullable|exists:users,id',
            'senior_manager_id' => 'nullable|exists:users,id',
        ]);

        $recruiter = User::findOrFail($request->user_id);
        
        if ($request->filled('parent_id')) {
            $recruiter->parent_id = $request->parent_id;
            $recruiter->save();
        }

        if ($request->filled('senior_manager_id') && $recruiter->parent_id) {
            $asstManager = User::find($recruiter->parent_id);
            if ($asstManager && $asstManager->id != $request->senior_manager_id) {
                $asstManager->parent_id = $request->senior_manager_id;
                $asstManager->save();
            }
        }

        return redirect()->back()->with('success', 'Recruiter Hierarchy reporting updated successfully for ' . $recruiter->name);
    }

    /**
     * Recruiter / Manager Claim Application Form (Strict Category Lock based on Auth::user()->software_category)
     */
    public function recruiterClaimForm(Request $request)
    {
        $user = Auth::user();
        $softwareCategory = $user->software_category ?? 'onrole';
        $department = str_contains($softwareCategory, 'offrole') ? 'offrole' : 'onrole';
        $claimCycle = $request->input('claim_cycle', 'monthly');
        $period = $request->input('period', date('Y-m'));

        $descendantIds = $user->descendantIds();
        $allEligibleUserIds = array_merge([$user->id], $descendantIds);

        // Fetch 40% Hold Retention Claims for On-Role
        $retentionHoldClaims = collect();
        if ($department === 'onrole') {
            $pastClaims = IncentiveClaim::where('user_id', $user->id)
                ->where('department', 'onrole')
                ->where('hold_balance_40_percent', '>', 0)
                ->whereNotIn('status', ['rejected'])
                ->get();

            foreach ($pastClaims as $pc) {
                $createdDate = \Carbon\Carbon::parse($pc->created_at ?? $pc->submitted_at);
                $daysElapsed = (int)now()->diffInDays($createdDate);
                $pc->days_elapsed = $daysElapsed;
                $pc->is_eligible_for_release = ($daysElapsed >= 30);
                $pc->days_remaining = max(0, 30 - $daysElapsed);
            }
            $retentionHoldClaims = $pastClaims;
        }

        // Fetch candidates based on Monthly or Quarterly cycle
        if ($claimCycle === 'quarterly') {
            $year = substr($period, 0, 4);
            $qNum = str_contains($period, '-Q') ? substr($period, 6, 1) : ceil(((int)substr($period, 5, 2)) / 3);
            $qStartMonth = (($qNum - 1) * 3) + 1;
            $qEndMonth = $qNum * 3;
            $startDate = \Carbon\Carbon::createFromDate($year, $qStartMonth, 1)->startOfMonth();
            $endDate = \Carbon\Carbon::createFromDate($year, $qEndMonth, 1)->endOfMonth();

            $candidates = Pipeline::with(['candidate', 'client', 'ownerUser', 'position.findClientGet'])
                ->whereIn('owner', $allEligibleUserIds)
                ->where('is_joined', 1)
                ->where(function($q) use ($softwareCategory) {
                    $q->where('software_category', $softwareCategory)
                      ->orWhereHas('position', function($pq) use ($softwareCategory) {
                          $pq->where('software_category', $softwareCategory);
                      });
                })
                ->whereBetween('joining_date', [$startDate, $endDate])
                ->get();
        } else {
            $candidates = Pipeline::with(['candidate', 'client', 'ownerUser', 'position.findClientGet'])
                ->whereIn('owner', $allEligibleUserIds)
                ->where('is_joined', 1)
                ->where(function($q) use ($softwareCategory) {
                    $q->where('software_category', $softwareCategory)
                      ->orWhereHas('position', function($pq) use ($softwareCategory) {
                          $pq->where('software_category', $softwareCategory);
                      });
                })
                ->whereYear('joining_date', substr($period, 0, 4))
                ->whereMonth('joining_date', substr($period, 5, 2))
                ->get();
        }



        // 1. Fetch Already Claimed Pipelines (Duplication Protection)
        $alreadyClaimedPipelineIds = IncentiveClaimItem::whereHas('claim', function($q) {
                $q->whereNotIn('status', ['rejected']);
            })
            ->pluck('pipeline_id')
            ->filter()
            ->unique()
            ->toArray();

        // 2. Perform Real-time Accounts Realization & Off-Role Payroll Verification
        foreach ($candidates as $c) {
            $c->is_already_claimed = in_array($c->id, $alreadyClaimedPipelineIds);
            
            if ($c->invoice_no) {
                $realization = $this->checkInvoiceRealization($c->invoice_no);
                $c->invoice_pending_amount = $realization['pending_amount'];
                $c->is_invoice_paid = $realization['is_paid'];
            } else {
                $c->invoice_pending_amount = null;
                $c->is_invoice_paid = false;
            }

            // Off-Role Payroll Software Onboarding & Eligibility Verification
            if (str_contains($softwareCategory, 'offrole')) {
                $aadhar = $c->candidate->aadhar_card ?? null;
                $mobile = $c->candidate->mobile ?? null;
                $joiningDate = $c->joining_date ?? null;
                $payrollCheck = $this->checkPayrollStatus($aadhar, $mobile, $joiningDate);

                $c->payroll_onboarded = $payrollCheck['is_onboarded'];
                $c->payroll_eligible = $payrollCheck['is_payroll_eligible'];
                $c->payroll_status_reason = $payrollCheck['reason'];

                // No Invoice Realization Check required for Off-Role
                $c->is_invoice_paid = true;
                $c->invoice_pending_amount = 0;
            } else {
                $c->payroll_onboarded = true;
                $c->payroll_eligible = true;
                $c->payroll_status_reason = 'Onrole Candidate';
            }
        }

        $selfCandidateCount = $candidates->where('owner', $user->id)->count();
        $teamCandidateCount = $candidates->where('owner', '!=', $user->id)->count();

        $invoices = ClientInvoice::where('month_year', $period)->get();
        $previousClaim = IncentiveClaim::where('user_id', $user->id)->latest('id')->first();
        $openingBalance = $previousClaim ? $previousClaim->closing_balance : 0;

        return view('pages.incentive.claim_form', compact(
            'candidates', 
            'invoices', 
            'department', 
            'period', 
            'claimCycle',
            'retentionHoldClaims',
            'openingBalance',
            'selfCandidateCount',
            'teamCandidateCount',
            'alreadyClaimedPipelineIds'
        ));
    }

    /**
     * Save / Update Invoice Number for a Joined Candidate (AJAX)
     */
    public function updatePipelineInvoice(Request $request)
    {
        $request->validate([
            'pipeline_id' => 'required|exists:pipelines,id',
            'invoice_no' => 'required|string',
        ]);

        $pipeline = Pipeline::findOrFail($request->pipeline_id);
        $pipeline->invoice_no = trim($request->invoice_no);
        $pipeline->save();

        $realization = $this->checkInvoiceRealization($pipeline->invoice_no);

        return response()->json([
            'status' => 'success',
            'pipeline_id' => $pipeline->id,
            'invoice_no' => $pipeline->invoice_no,
            'is_paid' => $realization['is_paid'],
            'pending_amount' => $realization['pending_amount'],
            'message' => $realization['is_paid'] ? 'Invoice fully paid (Eligible)' : 'Invoice pending amount: ₹' . number_format($realization['pending_amount'], 2),
        ]);
    }

    /**
     * Accounts / Payroll Realization Check Helper (API + DB Fallback)
     */
    public function checkInvoiceRealization($invoiceNo)
    {
        if (empty($invoiceNo)) {
            return ['is_paid' => false, 'pending_amount' => -1, 'invoice_amount' => 0];
        }

        $invNoClean = trim($invoiceNo);

        // 1. Primary: Call Payroll API Endpoint
        try {
            $baseUrl = rtrim(config('services.payroll.url', 'https://whiteforcepayroll.com/admin/api'), '/');
            $apiUrl = $baseUrl . '/get-tally-invoice-realization';
            $response = \Illuminate\Support\Facades\Http::timeout(3)->post($apiUrl, [
                'invoice_number' => $invNoClean,
                'invoice_no' => $invNoClean
            ]);

            if ($response->successful()) {
                $json = $response->json();
                if (isset($json['status']) && $json['status'] === 'success' && !empty($json['data'])) {
                    $item = is_array($json['data']) ? ($json['data'][0] ?? $json['data']) : [];
                    if (!empty($item)) {
                        return [
                            'is_paid' => (bool)($item['is_paid'] ?? $json['is_realized'] ?? false),
                            'pending_amount' => (float)($item['pending_amount'] ?? 0),
                            'invoice_amount' => (float)($item['invoice_amount'] ?? $json['realized_amount'] ?? 0),
                            'company_name' => $item['company_name'] ?? null,
                            'from_api' => true
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            // API Timeout/Offline -> Fallback to Direct DB Query below
        }

        // 2. Secondary: Direct DB Query to tally_invoices table
        try {
            $tallyInvoice = DB::table('tally_invoices')
                ->where('invoice_number', $invNoClean)
                ->where('is_deleted', 0)
                ->first();

            if ($tallyInvoice) {
                $pending = (float)$tallyInvoice->pending_amount;
                return [
                    'is_paid' => ($pending <= 0),
                    'pending_amount' => $pending,
                    'invoice_amount' => (float)$tallyInvoice->invoice_amount,
                    'company_name' => $tallyInvoice->company_name ?? null,
                    'from_api' => false
                ];
            }
        } catch (\Exception $e) {
            // DB fallback
        }

        // 3. Fallback: Local client_invoices table
        $localInvoice = ClientInvoice::where('invoice_number', $invNoClean)->first();
        if ($localInvoice) {
            $pending = max(0, $localInvoice->total_amount - $localInvoice->received_amount);
            return [
                'is_paid' => ($pending <= 0 || $localInvoice->payment_status === 'paid'),
                'pending_amount' => $pending,
                'invoice_amount' => (float)$localInvoice->total_amount,
                'from_api' => false
            ];
        }

        // Fallback default
        return ['is_paid' => true, 'pending_amount' => 0, 'invoice_amount' => 0, 'from_api' => false];
    }

    /**
     * Helper to verify Off-Role Candidate Onboarding & Payroll Generation Eligibility
     * 1. Matches candidate's aadhar_card (WF Plus) against wf_payroll_db.user uid_no
     * 2. Checks payroll table:
     *    - 0 payroll records => ELIGIBLE
     *    - >=1 payroll records => 1st payroll month MUST be Candidate Joining Month OR Next Month
     */
    public function checkPayrollStatus($aadharCard, $mobile, $joiningDate)
    {
        $cleanAadhar = preg_replace('/[^0-9]/', '', $aadharCard ?? '');
        $cleanMobile = preg_replace('/[^0-9]/', '', $mobile ?? '');

        if (empty($cleanAadhar) && empty($cleanMobile)) {
            return [
                'is_onboarded' => false,
                'is_payroll_eligible' => false,
                'reason' => 'Aadhaar Card and Mobile Number both missing in Candidate Profile'
            ];
        }

        // 1. Primary: Call Live Payroll HTTP API Endpoint
        try {
            $baseUrl = rtrim(config('services.payroll.url', 'https://whiteforcepayroll.com/admin/api'), '/');
            $apiUrl = $baseUrl . '/check-offrole-candidate-onboarding';
            $response = \Illuminate\Support\Facades\Http::timeout(3)->post($apiUrl, [
                'aadhaar_no' => $cleanAadhar,
                'phone' => $cleanMobile,
                'joining_date' => $joiningDate
            ]);

            if ($response->successful()) {
                $json = $response->json();
                if (isset($json['status']) && $json['status'] === 'success') {
                    return [
                        'is_onboarded' => (bool)($json['is_onboarded'] ?? false),
                        'is_payroll_eligible' => (bool)($json['is_payroll_eligible'] ?? false),
                        'reason' => $json['actual_reason'] ?? ($json['reason'] ?? 'Payroll Verified'),
                        'matched_by' => $json['matched_by'] ?? 'none',
                        'from_api' => true
                    ];
                }
            }
        } catch (\Exception $e) {
            // Live API call timeout / unreachable -> Seamless fallback to direct DB query below
        }

        try {
            $payrollUser = null;
            $conn = null;

            // Try configured 'payroll' DB connection first
            try {
                $conn = DB::connection('payroll');
                // Test connection ping
                $conn->getPdo();
            } catch (\Exception $e) {
                $conn = null;
            }

            // 1. Primary Check: Match Aadhaar Number with uid_no
            if (!empty($cleanAadhar)) {
                if ($conn) {
                    try {
                        $payrollUser = $conn->table('user')
                            ->where(function($q) use ($cleanAadhar) {
                                $q->where('uid_no', $cleanAadhar)
                                  ->orWhere(DB::raw("REPLACE(REPLACE(uid_no, ' ', ''), '-', '')"), $cleanAadhar);
                            })
                            ->first();
                    } catch (\Exception $e) {}
                }
                if (!$payrollUser) {
                    try {
                        $payrollUser = DB::table('wf_payroll_db.user')
                            ->where(function($q) use ($cleanAadhar) {
                                $q->where('uid_no', $cleanAadhar)
                                  ->orWhere(DB::raw("REPLACE(REPLACE(uid_no, ' ', ''), '-', '')"), $cleanAadhar);
                            })
                            ->first();
                    } catch (\Exception $e) {}
                }
            }

            // 2. Fallback Secondary Check: Match Mobile Number if Aadhaar not matched or missing
            if (!$payrollUser && !empty($cleanMobile)) {
                if ($conn) {
                    try {
                        $payrollUser = $conn->table('user')
                            ->where(function($q) use ($cleanMobile) {
                                $q->where('mobile', $cleanMobile)
                                  ->orWhere('phone', $cleanMobile)
                                  ->orWhere(DB::raw("REPLACE(REPLACE(mobile, ' ', ''), '-', '')"), $cleanMobile);
                            })
                            ->first();
                    } catch (\Exception $e) {}
                }
                if (!$payrollUser) {
                    try {
                        $payrollUser = DB::table('wf_payroll_db.user')
                            ->where(function($q) use ($cleanMobile) {
                                $q->where('mobile', $cleanMobile)
                                  ->orWhere('phone', $cleanMobile)
                                  ->orWhere(DB::raw("REPLACE(REPLACE(mobile, ' ', ''), '-', '')"), $cleanMobile);
                            })
                            ->first();
                    } catch (\Exception $e) {}
                }
            }

            // Fallback for default 'users' table
            if (!$payrollUser && DB::getSchemaBuilder()->hasTable('users')) {
                if (!empty($cleanAadhar) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'uid_no')) {
                    $payrollUser = DB::table('users')
                        ->where(function($q) use ($cleanAadhar) {
                            $q->where('uid_no', $cleanAadhar)
                              ->orWhere(DB::raw("REPLACE(REPLACE(uid_no, ' ', ''), '-', '')"), $cleanAadhar);
                        })
                        ->first();
                }
                if (!$payrollUser && !empty($cleanMobile)) {
                    $payrollUser = DB::table('users')
                        ->where(function($q) use ($cleanMobile) {
                            $q->where('mobile', $cleanMobile)
                              ->orWhere('phone', $cleanMobile);
                        })
                        ->first();
                }
            }

            if (!$payrollUser) {
                $identifierStr = !empty($cleanAadhar) ? 'Aadhaar ' . $cleanAadhar : 'Mobile ' . $cleanMobile;
                return [
                    'is_onboarded' => false,
                    'is_payroll_eligible' => false,
                    'reason' => 'Not Onboarded in Payroll Software (' . $identifierStr . ' not found)'
                ];
            }

            $userId = $payrollUser->user_id ?? ($payrollUser->id ?? null);

            // 2. Check payroll generation table in wf_payroll
            $payrollQuery = null;
            if ($conn) {
                try {
                    $payrollQuery = $conn->table('payroll')->where('user_id', $userId);
                } catch (\Exception $e) {}
            }
            if (!$payrollQuery) {
                try {
                    $payrollQuery = DB::table('wf_payroll_db.payroll')->where('user_id', $userId);
                } catch (\Exception $e) {
                    if (DB::getSchemaBuilder()->hasTable('payroll')) {
                        $payrollQuery = DB::table('payroll')->where('user_id', $userId);
                    }
                }
            }

            if (!$payrollQuery) {
                return [
                    'is_onboarded' => true,
                    'is_payroll_eligible' => true,
                    'reason' => 'Onboarded in Payroll (0 Payroll Generated)',
                    'payroll_count' => 0
                ];
            }

            $payrollCount = $payrollQuery->count();

            // Case A: 0 Payrolls generated => Eligible
            if ($payrollCount == 0) {
                return [
                    'is_onboarded' => true,
                    'is_payroll_eligible' => true,
                    'reason' => 'Onboarded in Payroll (0 Payroll Generated)',
                    'payroll_count' => 0
                ];
            }

            // Case B: >= 1 Payrolls generated => Get earliest 1st payroll month
            $firstPayroll = $payrollQuery->orderBy('payroll_id', 'asc')->first();
            $firstPayrollMonth = null;

            if (!empty($firstPayroll->month_year)) {
                $firstPayrollMonth = date('Y-m', strtotime($firstPayroll->month_year));
            } elseif (!empty($firstPayroll->payroll_date)) {
                $firstPayrollMonth = date('Y-m', strtotime($firstPayroll->payroll_date));
            } elseif (!empty($firstPayroll->created_at)) {
                $firstPayrollMonth = date('Y-m', strtotime($firstPayroll->created_at));
            }

            if (empty($joiningDate)) {
                return [
                    'is_onboarded' => true,
                    'is_payroll_eligible' => true,
                    'reason' => 'Onboarded in Payroll',
                    'payroll_count' => $payrollCount
                ];
            }

            $joiningCarbon = \Carbon\Carbon::parse($joiningDate);
            $joinedMonth = $joiningCarbon->format('Y-m');
            $nextMonth = $joiningCarbon->copy()->addMonth()->format('Y-m');

            // 1st payroll month MUST be Joined Month OR Next Month
            if ($firstPayrollMonth == $joinedMonth || $firstPayrollMonth == $nextMonth) {
                return [
                    'is_onboarded' => true,
                    'is_payroll_eligible' => true,
                    'reason' => 'Onboarded (1st Payroll: ' . $firstPayrollMonth . ' within Joining Window)',
                    'payroll_count' => $payrollCount,
                    'first_payroll_month' => $firstPayrollMonth
                ];
            } else {
                return [
                    'is_onboarded' => true,
                    'is_payroll_eligible' => false,
                    'reason' => 'Ineligible: 1st Payroll (' . $firstPayrollMonth . ') is beyond Joined Month (' . $joinedMonth . ') / Next Month (' . $nextMonth . ') window',
                    'payroll_count' => $payrollCount,
                    'first_payroll_month' => $firstPayrollMonth
                ];
            }

        } catch (\Exception $e) {
            return [
                'is_onboarded' => false,
                'is_payroll_eligible' => false,
                'reason' => 'Not Onboarded in Payroll Software (Verification Failed: ' . $e->getMessage() . ')',
                'error' => $e->getMessage()
            ];
        }
    }


    /**
     * Real-time Claim Calculation Engine (With Realization & Duplication Check)
     */
    public function calculateClaim(Request $request)
    {
        $user = Auth::user();
        $department = $request->department ?? 'onrole';
        $claimCycle = $request->claim_cycle ?? 'monthly';
        $pipelineIds = $request->pipeline_ids ?? [];
        $period = $request->period ?? date('Y-m');

        // Handle Retention Release Claim Calculation (On-Role 40% Hold Release)
        if ($claimCycle === 'retention_release' && $request->filled('retention_claim_id')) {
            $pastClaim = IncentiveClaim::where('id', $request->retention_claim_id)
                ->where('user_id', $user->id)
                ->first();

            if ($pastClaim && $pastClaim->hold_balance_40_percent > 0) {
                $createdDate = \Carbon\Carbon::parse($pastClaim->created_at ?? $pastClaim->submitted_at);
                $daysElapsed = (int)now()->diffInDays($createdDate);

                if ($daysElapsed >= 30) {
                    $releaseAmount = (float)$pastClaim->hold_balance_40_percent;
                    $previousClaim = IncentiveClaim::where('user_id', $user->id)->latest('id')->first();
                    $openingBalance = $previousClaim ? $previousClaim->closing_balance : 0;

                    return response()->json([
                        'status' => 'success',
                        'department' => 'onrole',
                        'claim_cycle' => 'retention_release',
                        'gross_claim' => $releaseAmount,
                        'self_incentive_total' => $releaseAmount,
                        'team_incentive_total' => 0,
                        'immediate_payout_60' => $releaseAmount,
                        'hold_balance_40' => 0,
                        'opening_balance' => $openingBalance,
                        'total_cash_disbursed' => $openingBalance + $releaseAmount,
                        'ineligible_count' => 0,
                        'items' => [],
                        'retention_claim_code' => $pastClaim->claim_code
                    ]);
                }
            }
        }

        // Fetch Already Claimed Pipelines (Duplication Protection)
        $alreadyClaimedPipelineIds = IncentiveClaimItem::whereHas('claim', function($q) {
                $q->whereNotIn('status', ['rejected']);
            })
            ->pluck('pipeline_id')
            ->filter()
            ->unique()
            ->toArray();

        $items = [];
        $grossClaim = 0;
        $selfIncentiveTotal = 0;
        $teamIncentiveTotal = 0;
        $ineligibleCount = 0;

        if ($department === 'onrole') {
            $onrollFormat = IncentiveFormat::with('slabs')
                ->where('department', 'onrole')
                ->where('is_active', true)
                ->first();

            $slabs = $onrollFormat ? $onrollFormat->slabs : collect();

            foreach ($pipelineIds as $pId) {
                // Duplication Check
                if (in_array($pId, $alreadyClaimedPipelineIds)) {
                    $ineligibleCount++;
                    continue;
                }

                $pipeline = Pipeline::find($pId);
                if (!$pipeline) continue;

                // Accounts Invoice Realization Check (pending_amount == 0)
                $realization = $this->checkInvoiceRealization($pipeline->invoice_no ?? '');
                if (!$realization['is_paid']) {
                    $ineligibleCount++;
                    continue; // Ineligible if invoice unpaid!
                }

                $isSelf = ($pipeline->owner == $user->id);
                $ctc = $pipeline->offerd_ctc ?? 0;
                $ratePercent = 5.0;

                foreach ($slabs as $s) {
                    if ($ctc >= $s->min_value && ($s->max_value == 0 || $ctc <= $s->max_value)) {
                        $ratePercent = $isSelf ? $s->recruiter_payout : ($s->manager_payout > 0 ? $s->manager_payout : 2.0);
                        break;
                    }
                }

                $monthlyClaim = ($ctc * $ratePercent) / 100;
                $newClosureAmount = isset($request->new_closure_ids[$pId]) ? 1000 : 0;
                $hrCoordinationAmount = isset($request->hr_coordination_ids[$pId]) ? 500 : 0;

                $totalItem = $monthlyClaim + $newClosureAmount + $hrCoordinationAmount;
                $grossClaim += $totalItem;

                if ($isSelf) {
                    $selfIncentiveTotal += $totalItem;
                } else {
                    $teamIncentiveTotal += $totalItem;
                }

                $items[] = [
                    'pipeline_id' => $pId,
                    'candidate_ctc' => $ctc,
                    'is_self' => $isSelf,
                    'monthly_claim' => $monthlyClaim,
                    'total_item_amount' => $totalItem,
                ];
            }

            $previousClaim = IncentiveClaim::where('user_id', $user->id)->latest('id')->first();
            $openingBalance = $previousClaim ? $previousClaim->closing_balance : 0;

            $immediatePayout60 = $grossClaim * 0.60;
            $holdBalance40 = $grossClaim * 0.40;
            $totalCashDisbursed = $openingBalance + $immediatePayout60;

            return response()->json([
                'status' => 'success',
                'department' => 'onrole',
                'gross_claim' => $grossClaim,
                'self_incentive_total' => $selfIncentiveTotal,
                'team_incentive_total' => $teamIncentiveTotal,
                'immediate_payout_60' => $immediatePayout60,
                'hold_balance_40' => $holdBalance40,
                'opening_balance' => $openingBalance,
                'total_cash_disbursed' => $totalCashDisbursed,
                'ineligible_count' => $ineligibleCount,
                'items' => $items,
            ]);

        } else {
            // Offroll Staffing Logic (Includes Payroll Onboarding with Mobile Fallback; No Invoice Check required)
            $eligiblePipelines = [];
            
            foreach ($pipelineIds as $pId) {
                if (in_array($pId, $alreadyClaimedPipelineIds)) {
                    $ineligibleCount++;
                    continue;
                }

                $pipeline = Pipeline::with('candidate')->find($pId);
                if (!$pipeline) continue;

                // Offrole Payroll Onboarding & Eligibility Check (Aadhaar primary, Mobile fallback)
                $payrollCheck = $this->checkPayrollStatus(
                    $pipeline->candidate->aadhar_card ?? null,
                    $pipeline->candidate->mobile ?? null,
                    $pipeline->joining_date ?? null
                );

                if (!$payrollCheck['is_payroll_eligible']) {
                    $ineligibleCount++;
                    continue;
                }

                $eligiblePipelines[] = $pipeline;
            }

            $claimedPipelines = collect($eligiblePipelines);

            $selfCount = $claimedPipelines->where('owner', $user->id)->count();
            $teamCount = $claimedPipelines->where('owner', '!=', $user->id)->count();
            $totalClaimedCount = count($claimedPipelines);

            $monthlySlabCandidateCount = min($totalClaimedCount, 31);
            $quarterlyOverflowCount = max(0, $totalClaimedCount - 31);

            $offrollFormat = IncentiveFormat::with('slabs')
                ->where('department', 'offrole')
                ->where('claim_cycle', 'monthly')
                ->first();

            $selfPayout = 0;
            $teamPayout = 0;

            if ($offrollFormat && $monthlySlabCandidateCount >= 9) {
                foreach ($offrollFormat->slabs as $s) {
                    if ($monthlySlabCandidateCount >= $s->min_value && ($s->max_value == 0 || $monthlySlabCandidateCount <= $s->max_value)) {
                        $selfPayout = $selfCount * ($s->recruiter_payout / max(1, $monthlySlabCandidateCount));
                        $teamPayout = $teamCount * ($s->manager_payout / max(1, $monthlySlabCandidateCount));
                        break;
                    }
                }
            }

            $grossClaim = $selfPayout + $teamPayout;

            return response()->json([
                'status' => 'success',
                'department' => 'offrole',
                'self_count' => $selfCount,
                'team_count' => $teamCount,
                'claimed_count' => $totalClaimedCount,
                'matched_invoice_count' => $totalClaimedCount,
                'monthly_slab_candidate_count' => $monthlySlabCandidateCount,
                'quarterly_overflow_count' => $quarterlyOverflowCount,
                'self_payout' => $selfPayout,
                'team_payout' => $teamPayout,
                'gross_claim' => $grossClaim,
                'ineligible_count' => $ineligibleCount,
            ]);
        }
    }

    /**
     * Submit Incentive Claim
     */
    public function storeClaim(Request $request)
    {
        $user = Auth::user();
        $period = $request->period ?? date('Y-m');
        $department = $request->department ?? 'onrole';
        $claimCycle = $request->claim_cycle ?? 'monthly';
        $pipelineIds = $request->pipeline_ids ?? [];

        // Handle Retention Release Claim Submission
        if ($claimCycle === 'retention_release' && $request->filled('retention_claim_id')) {
            $pastClaim = IncentiveClaim::findOrFail($request->retention_claim_id);
            $releaseAmount = (float)$pastClaim->hold_balance_40_percent;

            $previousClaim = IncentiveClaim::where('user_id', $user->id)->latest('id')->first();
            $openingBalance = $previousClaim ? $previousClaim->closing_balance : 0;
            $disbursed = $openingBalance + $releaseAmount;
            $claimCode = 'CLM-RETENTION-' . time();

            $claim = IncentiveClaim::create([
                'claim_code' => $claimCode,
                'user_id' => $user->id,
                'department' => 'onrole',
                'software_category' => $user->software_category ?? 'default',
                'claim_cycle' => 'retention_release',
                'period' => $period,
                'claimed_candidate_count' => 0,
                'matched_invoice_candidate_count' => 0,
                'gross_claim_amount' => $releaseAmount,
                'immediate_payout_60_percent' => $releaseAmount,
                'hold_balance_40_percent' => 0,
                'opening_balance' => $openingBalance,
                'total_payout_disbursed' => $disbursed,
                'closing_balance' => 0,
                'status' => 'submitted',
                'recruiter_remarks' => 'Application for 40% Retention Hold Release for Claim ' . $pastClaim->claim_code,
                'submitted_at' => now(),
            ]);

            $pastClaim->hold_balance_40_percent = 0;
            $pastClaim->save();

            return redirect()->route('incentive.my_claims')->with('success', '40% Retention Hold Release Claim submitted successfully! Code: ' . $claimCode);
        }

        if (empty($pipelineIds)) {
            return redirect()->back()->with('error', 'Please select at least one eligible candidate to submit a claim.');
        }

        // 1. Recalculate Gross Claim dynamically on backend
        $calcRequest = new Request([
            'department' => $department,
            'period' => $period,
            'pipeline_ids' => $pipelineIds
        ]);
        $calcResponse = $this->calculateClaim($calcRequest);
        $calcData = $calcResponse->getData(true);

        $grossClaim = $calcData['gross_claim'] ?? ($request->gross_claim_amount ?? 0);
        
        $isOffrole = ($department === 'offrole' || str_contains($user->software_category ?? '', 'offrole'));

        if ($isOffrole) {
            // Off-Role gets 100% Full Payout immediately (No 60/40 Retention Hold Split)
            $payout60 = $grossClaim;
            $hold40 = 0;
        } else {
            // On-Role retains 60/40 Split
            $payout60 = $grossClaim * 0.60;
            $hold40 = $grossClaim * 0.40;
        }

        $previousClaim = IncentiveClaim::where('user_id', $user->id)->latest('id')->first();
        $openingBalance = $previousClaim ? $previousClaim->closing_balance : 0;
        $disbursed = $openingBalance + $payout60;

        $claimCode = 'CLM-' . strtoupper($department) . '-' . time();

        $claim = IncentiveClaim::create([
            'claim_code' => $claimCode,
            'user_id' => $user->id,
            'department' => $department,
            'software_category' => $user->software_category ?? 'default',
            'claim_cycle' => $request->claim_cycle ?? 'monthly',
            'period' => $period,
            'claimed_candidate_count' => count($pipelineIds),
            'matched_invoice_candidate_count' => count($pipelineIds),
            'monthly_slab_candidate_count' => min(count($pipelineIds), 31),
            'quarterly_overflow_candidate_count' => max(0, count($pipelineIds) - 31),
            'gross_claim_amount' => $grossClaim,
            'immediate_payout_60_percent' => $payout60,
            'hold_balance_40_percent' => $hold40,
            'opening_balance' => $openingBalance,
            'total_payout_disbursed' => $disbursed,
            'closing_balance' => $hold40,
            'status' => 'submitted',
            'recruiter_remarks' => $request->recruiter_remarks,
            'submitted_at' => now(),
        ]);

        // 2. Save individual candidate items
        if (!empty($calcData['items'])) {
            foreach ($calcData['items'] as $item) {
                $pipeline = Pipeline::find($item['pipeline_id']);
                if (!$pipeline) continue;

                IncentiveClaimItem::create([
                    'incentive_claim_id' => $claim->id,
                    'pipeline_id' => $item['pipeline_id'],
                    'candidate_id' => $pipeline->candidate_id ?? null,
                    'candidate_ctc' => $item['candidate_ctc'] ?? 0,
                    'total_item_amount' => $item['total_item_amount'] ?? 0,
                ]);
            }
        } else {
            foreach ($pipelineIds as $pId) {
                $pipeline = Pipeline::find($pId);
                if (!$pipeline) continue;

                IncentiveClaimItem::create([
                    'incentive_claim_id' => $claim->id,
                    'pipeline_id' => $pId,
                    'candidate_id' => $pipeline->candidate_id ?? null,
                    'candidate_ctc' => $pipeline->offerd_ctc ?? 0,
                    'total_item_amount' => ($pipeline->offerd_ctc ?? 0) * 0.05,
                ]);
            }
        }

        $this->generateHierarchyPayoutLogs($claim, $user);

        return redirect()->route('incentive.my_claims')->with('success', 'Incentive Claim submitted successfully! Claim Code: ' . $claimCode);
    }


    /**
     * My Claims List
     */
    public function myClaims()
    {
        $claims = IncentiveClaim::where('user_id', Auth::id())
            ->with(['items', 'payoutLogs'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('pages.incentive.my_claims', compact('claims'));
    }

    /**
     * Accounts Verification & Approval Panel
     */
    public function accountsPanel()
    {
        $claims = IncentiveClaim::with(['user', 'items', 'payoutLogs'])
            ->orderBy('id', 'desc')
            ->paginate(25);

        return view('pages.incentive.accounts_panel', compact('claims'));
    }

    /**
     * Approve Claim & Disburse
     */
    public function approveClaim(Request $request, $id)
    {
        $claim = IncentiveClaim::findOrFail($id);
        $claim->status = 'approved';
        $claim->admin_remarks = $request->remarks;
        $claim->approved_at = now();
        $claim->save();

        IncentivePayoutLog::where('incentive_claim_id', $claim->id)
            ->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Claim ' . $claim->claim_code . ' approved successfully!');
    }

    /**
     * Traverse Hierarchy to Calculate Role Payouts
     */
    private function calculateHierarchyPayouts($user, $headcount, $format)
    {
        $payouts = [
            'recruiter' => 0,
            'manager' => 0,
            'sr_manager' => 0,
            'gm' => 0,
        ];

        if (!$format || $headcount < 9) return $payouts;

        foreach ($format->slabs as $s) {
            if ($headcount >= $s->min_value && ($s->max_value == 0 || $headcount <= $s->max_value)) {
                $payouts['recruiter'] = $s->recruiter_payout;
                $payouts['manager'] = $s->manager_payout;
                $payouts['sr_manager'] = $s->sr_manager_payout;
                $payouts['gm'] = $s->gm_payout;
                break;
            }
        }

        return $payouts;
    }

    /**
     * Generate Hierarchy Logs in Database
     */
    private function generateHierarchyPayoutLogs($claim, $user)
    {
        $format = IncentiveFormat::with('slabs')
            ->where('department', 'offrole')
            ->where('claim_cycle', 'monthly')
            ->first();

        $payouts = $this->calculateHierarchyPayouts($user, $claim->monthly_slab_candidate_count, $format);

        IncentivePayoutLog::create([
            'incentive_claim_id' => $claim->id,
            'user_id' => $user->id,
            'role_name' => 'Recruiter / Self',
            'payout_amount' => $claim->department === 'onrole' ? $claim->immediate_payout_60_percent : $payouts['recruiter'],
            'payout_type' => 'monthly',
            'status' => 'pending',
        ]);

        if ($user->parent_id && $payouts['manager'] > 0) {
            IncentivePayoutLog::create([
                'incentive_claim_id' => $claim->id,
                'user_id' => $user->parent_id,
                'role_name' => 'Manager',
                'payout_amount' => $payouts['manager'],
                'payout_type' => 'monthly',
                'status' => 'pending',
            ]);

            $manager = User::find($user->parent_id);
            if ($manager && $manager->parent_id && $payouts['sr_manager'] > 0) {
                IncentivePayoutLog::create([
                    'incentive_claim_id' => $claim->id,
                    'user_id' => $manager->parent_id,
                    'role_name' => 'Sr. Manager',
                    'payout_amount' => $payouts['sr_manager'],
                    'payout_type' => 'monthly',
                    'status' => 'pending',
                ]);

                $srManager = User::find($manager->parent_id);
                if ($srManager && $srManager->parent_id && $payouts['gm'] > 0) {
                    IncentivePayoutLog::create([
                        'incentive_claim_id' => $claim->id,
                        'user_id' => $srManager->parent_id,
                        'role_name' => 'GM',
                        'payout_amount' => $payouts['gm'],
                        'payout_type' => 'monthly',
                        'status' => 'pending',
                    ]);
                }
            }
        }
    }
}
