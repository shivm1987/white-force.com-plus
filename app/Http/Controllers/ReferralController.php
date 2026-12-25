<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CandidateLoginUser;
use App\Models\CandidateReferral;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ReferralController extends Controller
{
    /**
     * Handle the referral link redirection.
     *
     * @param string $referral_code
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function handleReferral($referral_code, Request $request)
    {
        // 1. Find the referrer candidate
        $referrer = CandidateLoginUser::where('referral_code', $referral_code)->first();

        // 2. Log the click in the database
        if ($referrer) {
            CandidateReferral::create([
                'referrer_id' => $referrer->id,
                'referral_code' => $referral_code,
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
                'status' => 'clicked',
            ]);
        }

        // 3. Detect the OS and redirect/render redirection template
        $userAgent = strtolower($request->header('User-Agent'));
        $isAndroid = str_contains($userAgent, 'android');
        $isiOS = str_contains($userAgent, 'iphone') || str_contains($userAgent, 'ipad') || str_contains($userAgent, 'ipod');

        // Play Store & App Store links
        $playStoreUrl = 'https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp&referrer=referral_code%3D' . urlencode($referral_code);
        $appStoreUrl = 'https://apps.apple.com/app/wf-jobs/id6448666358'; // Placeholder/default iOS link
        $deepLinkUrl = 'wfjobs://referral/' . $referral_code;

        // Render the premium visual redirection page
        return view('referral.redirect', compact(
            'referral_code', 
            'referrer', 
            'isAndroid', 
            'isiOS', 
            'playStoreUrl', 
            'appStoreUrl', 
            'deepLinkUrl'
        ));
    }

    /**
     * Get candidate's referral details (code and link).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getReferralDetails(Request $request): JsonResponse
    {
        $request->validate([
            'candidate_id' => 'required|integer',
        ]);

        $candidate = CandidateLoginUser::where('candidate_id', $request->candidate_id)->first();

        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate user not found',
            ], 404);
        }

        // Generate referral code lazily if it doesn't exist
        if (empty($candidate->referral_code)) {
            $randomString = strtoupper(Str::random(6));
            $candidate->referral_code = 'WF' . $randomString . $candidate->id;
            $candidate->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Referral details retrieved successfully',
            'data' => [
                'referral_code' => $candidate->referral_code,
                'referral_link' => url('/refer/' . $candidate->referral_code),
            ]
        ], 200);
    }

    /**
     * Track app download / install via referral code.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function trackReferralDownload(Request $request): JsonResponse
    {
        $request->validate([
            'referral_code' => 'required|string',
            'device_id' => 'nullable|string',
        ]);

        $referrer = CandidateLoginUser::where('referral_code', $request->referral_code)->first();

        if (!$referrer) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid referral code',
            ], 404);
        }

        // Record the download status in database
        $referralLog = CandidateReferral::create([
            'referrer_id' => $referrer->id,
            'referral_code' => $request->referral_code,
            'device_id' => $request->device_id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'status' => 'downloaded',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Referral download tracked successfully',
            'data' => $referralLog
        ], 200);
    }

    /**
     * Get candidate's referral history and statistics.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getReferralStats(Request $request): JsonResponse
    {
        $request->validate([
            'candidate_id' => 'required|integer',
        ]);

        $candidate = CandidateLoginUser::where('candidate_id', $request->candidate_id)->first();

        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate user not found',
            ], 404);
        }

        $perPage = (int)$request->get('per_page', 10);

        // Fetch counts
        $totalClicks = CandidateReferral::where('referrer_id', $candidate->id)->count();
        $totalDownloads = CandidateReferral::where('referrer_id', $candidate->id)
            ->whereIn('status', ['downloaded', 'registered'])
            ->count();
        $totalRegistrations = CandidateReferral::where('referrer_id', $candidate->id)
            ->where('status', 'registered')
            ->count();

        // Fetch history
        $referrals = CandidateReferral::where('referrer_id', $candidate->id)
            ->with('referredCandidate')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        // Map and mask the data for privacy
        $historyData = collect($referrals->items())->map(function ($referral) {
            $name = 'Candidate';
            $mobile = 'N/A';
            $registeredAt = null;

            if ($referral->referredCandidate) {
                // Mask name: e.g. "Ganesh Thapa" -> "G***** T****"
                $rawName = $referral->referredCandidate->name;
                $nameParts = explode(' ', $rawName);
                $maskedParts = [];
                foreach ($nameParts as $part) {
                    if (strlen($part) > 2) {
                        $maskedParts[] = substr($part, 0, 1) . str_repeat('*', strlen($part) - 2) . substr($part, -1);
                    } else if (strlen($part) > 0) {
                        $maskedParts[] = $part[0] . str_repeat('*', strlen($part) - 1);
                    }
                }
                $name = implode(' ', $maskedParts);

                // Mask mobile: "9876543210" -> "******3210"
                $rawMobile = $referral->referredCandidate->mobile;
                if (strlen($rawMobile) >= 10) {
                    $mobile = str_repeat('*', strlen($rawMobile) - 4) . substr($rawMobile, -4);
                } else if (strlen($rawMobile) > 0) {
                    $mobile = str_repeat('*', strlen($rawMobile));
                }
                $registeredAt = $referral->referredCandidate->created_at->toDateTimeString();
            }

            return [
                'id' => $referral->id,
                'referral_code' => $referral->referral_code,
                'status' => $referral->status,
                'device_id' => $referral->device_id,
                'click_time' => $referral->created_at->toDateTimeString(),
                'registration_time' => $registeredAt,
                'referred_candidate' => [
                    'name' => $name,
                    'mobile' => $mobile,
                ]
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Referral statistics retrieved successfully',
            'data' => [
                'stats' => [
                    'total_clicks' => $totalClicks,
                    'total_downloads' => $totalDownloads,
                    'total_registrations' => $totalRegistrations,
                ],
                'history' => $historyData,
                'pagination' => [
                    'current_page' => $referrals->currentPage(),
                    'last_page' => $referrals->lastPage(),
                    'per_page' => $referrals->perPage(),
                    'total' => $referrals->total(),
                    'next_page_url' => $referrals->nextPageUrl(),
                    'prev_page_url' => $referrals->previousPageUrl(),
                ]
            ]
        ], 200);
    }
}
