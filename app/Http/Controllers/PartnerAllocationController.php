<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\FranchiseAllocation;
use App\Mail\PartnerAllocationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


ini_set('memory_limit', '2048M');
class PartnerAllocationController extends Controller
{
    public function index()
    {
        $partners = DB::table('users')->where('software_category', 'partner')->get();
        return view('partner.franchise.allocate', compact('partners'));
    }
    // skill_set to skill match
    public function availablePositions(Request $request)
    {
        $franchise_Allocated_id = FranchiseAllocation::where('user_id', $request->user_id)->where('data_type', 'position')->pluck('data_id')->toArray();
        // $query = Position::where('position_for', ['partner', 'both'])->where('is_active', 1)->where('is_close', 0)->whereNotIn('id', $franchise_Allocated_id);
        $query = Position::where('is_active', 1)->where('is_close', 0)->where('software_category', Auth::user()->software_category)->whereNotIn('id', $franchise_Allocated_id);
        if ($request->filled('search')) {
            $query->where('position_name', 'like', '%' . $request->search . '%');
        }
        $positions = $query->orderBy('id', 'desc')->paginate(10);
        return response()->json($positions);
    }

    public function availableCandidates(Request $request)
    {
        if (!$request->filled('position_ids')) {
            return response()->json(['data' => [], 'current_page' => 1, 'last_page' => 1]);
        }

        $positions  = Position::whereIn('id', $request->position_ids)->get(['skill_set', 'industry']);
        $skills     = $positions->flatMap(fn($p) => array_map('trim', explode(',', $p->skills_set)))->filter()->unique();
        $industries = $positions->pluck('industry')->filter()->unique();

        $query = Candidate::where(function ($q) use ($skills) {
            foreach ($skills as $skill) {
                $q->orWhere('skills_name', 'like', '%' . $skill . '%');
            }
        })
            ->whereIn('industry', $industries);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $candidates = $query->orderBy('id', 'desc')->paginate(10);
        return response()->json($candidates);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|array|min:1',
            'user_id.*'     => 'integer|exists:users,id',
            'candidate_ids' => 'array',
            'position_ids'  => 'array',
        ]);

        $partnerIds   = array_unique($request->user_id);
        $reqCandidates = $request->candidate_ids ?? [];
        $reqPositions  = $request->position_ids ?? [];

        if (empty($reqCandidates) && empty($reqPositions)) {
            return back()->with('error', 'Please select at least one candidate or position');
        }

        $partnerNames = DB::table('users')->whereIn('id', $partnerIds)->pluck('name', 'id');
        $now     = now();
        $rows    = [];
        $skipped = [];
        $doneFor = 0;

        foreach ($partnerIds as $partnerId) {
            $name = $partnerNames[$partnerId] ?? ('#' . $partnerId);

            $alreadyCandidates = DB::table('franchise_allocations')
                ->where('user_id', $partnerId)->where('data_type', 'candidate')
                ->pluck('data_id')->toArray();
            $alreadyPositions = DB::table('franchise_allocations')
                ->where('user_id', $partnerId)->where('data_type', 'position')
                ->pluck('data_id')->toArray();

            $candidateIds = array_values(array_diff($reqCandidates, $alreadyCandidates));
            $positionIds  = array_values(array_diff($reqPositions, $alreadyPositions));

            $requested = count($candidateIds) + count($positionIds);
            if ($requested === 0) {
                $skipped[] = "{$name} (already allocated)";
                continue;
            }

            $recharge = DB::table('partner_recharges')
                ->where('user_id', $partnerId)->latest('id')->first();

            // recharge exist karta hai to hi credit-limit check lagao
            if ($recharge) {
                $remaining = $this->getRemainingCredits($partnerId);
                if ($requested > $remaining) {
                    $skipped[] = "{$name} (only {$remaining} credits left, needs {$requested})";
                    continue;
                }
            }

            foreach ($candidateIds as $id) {
                $rows[] = [
                    'user_id' => $partnerId,
                    'recharge_id' => $recharge->id ?? null,
                    'data_type' => 'candidate',
                    'data_id' => $id,
                    'delivered_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach ($positionIds as $id) {
                $rows[] = [
                    'user_id' => $partnerId,
                    'recharge_id' => $recharge->id ?? null,
                    'data_type' => 'position',
                    'data_id' => $id,
                    'delivered_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            $doneFor++;
        }

        if (empty($rows)) {
            return back()->with('error', 'Nothing allocated. Skipped: ' . implode(', ', $skipped));
        }

        try {
            DB::transaction(function () use ($rows) {
                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table('franchise_allocations')->insert($chunk);
                }
            });
        } catch (\Throwable $e) {
            \Log::error('Allocation insert failed: ' . $e->getMessage());
            return back()->with('error', 'Insert failed, please check logs');
        }

        // Har allocated partner ko email + email_send_logs me entry
        // Login user ka SMTP (email_app_password table se)
        $authUser = auth()->user();

        $smtp = DB::table('email_app_password')
            ->where('user_id', $authUser->id)
            ->whereNotNull('email_address')
            ->whereNotNull('app_password')
            ->orderByDesc('id')
            ->first();

        $mailerName = config('mail.default');
        $fromEmail  = config('mail.from.address');
        $fromName   = config('mail.from.name');

        $smtpHost = null;
        if ($smtp) {
            $accountType = strtolower(trim($smtp->account_type ?? ''));
            if ($accountType === 'gmail') {
                $smtpHost = 'smtp.gmail.com';
            } elseif ($accountType === 'zoho') {
                $smtpHost = 'smtp.zoho.in';
            }
        }

        if ($smtpHost) {
            config(['mail.mailers.user_smtp' => [
                'transport'  => 'smtp',
                'host'       => $smtpHost,
                'port'       => 587,
                'encryption' => 'tls',
                'username'   => $smtp->email_address,
                // Gmail app password me spaces hote hain, unhe hata do
                'password'   => $accountType === 'gmail' ? str_replace(' ', '', $smtp->app_password) : $smtp->app_password,
                'timeout'    => 30,
            ]]);
            app('mail.manager')->purge('user_smtp');

            $mailerName = 'user_smtp';
            $fromEmail  = $smtp->email_address;
            $fromName   = $smtp->user_name ?: $authUser->name;
        }

        $partners = DB::table('users')
            ->whereIn('id', array_unique(array_column($rows, 'user_id')))
            ->where('software_category', 'partner')
            ->get(['id', 'name', 'email']);

        foreach ($partners as $partner) {
            if (empty($partner->email)) {
                continue;
            }

            $partnerRows    = collect($rows)->where('user_id', $partner->id);
            $positionCount  = $partnerRows->where('data_type', 'position')->count();
            $candidateCount = $partnerRows->where('data_type', 'candidate')->count();
            $subject        = "New Data Allocated - {$positionCount} Positions, {$candidateCount} Candidates";

            $logId = DB::table('email_send_logs')->insertGetId([
                'user_id'    => $partner->id,
                'from_email' => $fromEmail,
                'to_email'   => $partner->email,
                'subject'    => $subject,
                'status'     => 'queued',
                'context'    => 'allocated_position',
                'ref_id'     => $partner->id,
                'error'      => null,
                'tag'        => 'partner_allocation',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            try {
                $mailable = (new PartnerAllocationMail($partner, $positionCount, $candidateCount, $subject))
                    ->from($fromEmail, $fromName);

                Mail::mailer($mailerName)->to($partner->email)->send($mailable);

                DB::table('email_send_logs')->where('id', $logId)->update([
                    'status'     => 'sent',
                    'updated_at' => now(),
                ]);
            } catch (\Throwable $e) {
                DB::table('email_send_logs')->where('id', $logId)->update([
                    'status'     => 'failed',
                    'error'      => mb_substr($e->getMessage(), 0, 255),
                    'updated_at' => now(),
                ]);
                \Log::error('Partner allocation mail failed for user ' . $partner->id . ': ' . $e->getMessage());
            }
        }

        $msg = count($rows) . " items allocated to {$doneFor} partner(s) successfully";
        if ($skipped) {
            return back()->with('success', $msg)
                ->with('error', 'Skipped: ' . implode(', ', $skipped));
        }
        return back()->with('success', $msg);
    }




    public function destroy(Request $request)
    {
        DB::table('franchise_allocations')
            ->where('user_id', $request->user_id)
            ->where('data_type', $request->data_type)
            ->where('data_id', $request->data_id)
            ->delete();

        return back()->with('success', 'Allocation removed successfully');
    }

    function getRemainingCredits(int $userId): int
    {
        $totalCredits = DB::table('partner_recharges')->where('user_id', $userId)->sum('credits');
        $totalAllocated = DB::table('franchise_allocations')->where('user_id', $userId)->count();
        return max(0, $totalCredits - $totalAllocated);
    }

    public function rechargePartner(Request $request)
    {
        $request->validate([
            'franchise_user_id' => 'required|integer|exists:users,id',
            'partner_user_id'   => 'required|integer|exists:users,id',
            'credits'           => 'required|integer|min:1',
        ]);

        $remaining = $this->getRemainingFranchiseCredits($request->franchise_user_id);

        if ($request->credits > $remaining) {
            return back()->with('error', "Franchise has only {$remaining} credits remaining");
        }

        DB::table('partner_recharges')->insert([
            'user_id'    => $request->partner_user_id,
            'credits'    => $request->credits,
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Partner recharged successfully');
    }

    public function report()
    {
        $report = DB::table('franchise_allocations')
            ->join('users', 'users.id', '=', 'franchise_allocations.user_id')
            ->select(
                'users.id',
                'users.name',
                'franchise_allocations.data_type',
                DB::raw('COUNT(*) as total'),
                DB::raw('MAX(franchise_allocations.delivered_at) as delivered_at')
            )
            ->groupBy('users.id', 'users.name', 'franchise_allocations.data_type')
            ->get();

        return view('partner.franchise.report', compact('report'));
    }
}
