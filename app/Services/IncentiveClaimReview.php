<?php

namespace App\Services;

use App\Models\History;
use App\Models\IncentiveClaim;
use App\Models\IncentiveClaimAction;
use App\Models\IncentiveClaimItem;
use App\Models\IncentivePayoutLog;
use App\Models\Pipeline;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Accounts review of incentive claims (used by the Payroll accounts panel through the API
 * and by the WF Plus approvals page). Every action is written to incentive_claim_actions
 * with the actor and remark, so seniors can audit who verified / approved / paid what.
 *
 * Flow:  submitted --verify--> accounts_verified --approve--> approved --mark_paid--> paid
 *        submitted / accounts_verified --reject--> rejected
 */
class IncentiveClaimReview
{
    const STATUS = [
        'submitted' => ['Pending verification', 'amber'],
        'accounts_verified' => ['Verified · awaiting approval', 'blue'],
        'approved' => ['Approved · payment pending', 'green'],
        'paid' => ['Paid', 'green'],
        'rejected' => ['Rejected', 'red'],
    ];

    // level 1 = Verifier, level 2 = Approver (set per accounts user in Payroll)
    const ACTIONS = [
        'verify' => ['from' => ['submitted'], 'to' => 'accounts_verified', 'level' => 1, 'remarks' => false, 'label' => 'Verified'],
        'approve' => ['from' => ['accounts_verified'], 'to' => 'approved', 'level' => 2, 'remarks' => true, 'label' => 'Approved'],
        'reject' => ['from' => ['submitted', 'accounts_verified'], 'to' => 'rejected', 'level' => 1, 'remarks' => true, 'label' => 'Rejected'],
        'mark_paid' => ['from' => ['approved'], 'to' => 'paid', 'level' => 2, 'remarks' => false, 'label' => 'Marked paid'],
    ];

    const ACTION_LABELS = [
        'submitted' => 'Submitted',
        'verified' => 'Verified',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'paid' => 'Marked paid',
    ];

    /* ------------------------------------------------------------------ */
    /*  Actions                                                            */
    /* ------------------------------------------------------------------ */

    /**
     * @param array $actor ['source' => 'payroll'|'wfplus', 'id', 'name', 'email', 'role', 'level' => 1|2, 'ip']
     * @return array [bool ok, string message, ?IncentiveClaim]
     */
    public function act(int $claimId, string $action, ?string $remarks, array $actor, ?string $paymentReference = null): array
    {
        $rule = self::ACTIONS[$action] ?? null;
        if (!$rule) {
            return [false, 'Unknown action.', null];
        }
        if ((int) ($actor['level'] ?? 0) < $rule['level']) {
            return [false, 'You do not have permission to ' . str_replace('_', ' ', $action) . ' claims.', null];
        }
        $remarks = trim((string) $remarks);
        if ($rule['remarks'] && $remarks === '') {
            return [false, 'Please enter a remark.', null];
        }

        return DB::transaction(function () use ($claimId, $action, $rule, $remarks, $actor, $paymentReference) {
            $claim = IncentiveClaim::lockForUpdate()->find($claimId);
            if (!$claim) {
                return [false, 'Claim not found.', null];
            }
            if (!in_array($claim->status, $rule['from'], true)) {
                return [false, 'Claim is "' . $this->statusLabel($claim->status) . '" — it cannot be ' . strtolower($rule['label']) . ' now.', $claim];
            }

            $from = $claim->status;
            $claim->status = $rule['to'];
            $stamp = trim(($actor['name'] ?? 'User') . ': ' . $remarks);

            switch ($action) {
                case 'verify':
                    $claim->accounts_verified_at = now();
                    if ($remarks !== '') {
                        $claim->accounts_remarks = $stamp;
                    }
                    break;
                case 'approve':
                    $claim->approved_at = now();
                    $claim->admin_remarks = $stamp;
                    break;
                case 'reject':
                    $claim->rejected_at = now();
                    $claim->accounts_remarks = $stamp;
                    // A rejected held-share release gives the hold back to the original claim
                    if ($claim->claim_cycle === 'retention_release' && $claim->parent_claim_id) {
                        IncentiveClaim::where('id', $claim->parent_claim_id)
                            ->increment('hold_balance_40_percent', (float) $claim->gross_claim_amount);
                    }
                    break;
                case 'mark_paid':
                    $claim->paid_at = now();
                    $claim->payment_reference = $paymentReference ? trim($paymentReference) : null;
                    break;
            }
            $claim->save();

            $logStatus = ['approve' => 'approved', 'mark_paid' => 'paid', 'reject' => 'rejected'][$action] ?? null;
            if ($logStatus) {
                IncentivePayoutLog::where('incentive_claim_id', $claim->id)->update(['status' => $logStatus]);
            }

            $this->log($claim, ['verify' => 'verified', 'approve' => 'approved', 'reject' => 'rejected', 'mark_paid' => 'paid'][$action], $from, $remarks, $actor, $paymentReference);

            return [true, 'Claim ' . $claim->claim_code . ' ' . strtolower($rule['label']) . '.', $claim];
        });
    }

    public function log(IncentiveClaim $claim, string $action, ?string $from, ?string $remarks, array $actor, ?string $paymentReference = null): IncentiveClaimAction
    {
        return IncentiveClaimAction::create([
            'incentive_claim_id' => $claim->id,
            'action' => $action,
            'from_status' => $from,
            'to_status' => $claim->status,
            'remarks' => $remarks !== '' ? $remarks : null,
            'payment_reference' => $paymentReference ?: null,
            'actor_source' => $actor['source'] ?? 'wfplus',
            'actor_id' => $actor['id'] ?? null,
            'actor_name' => mb_substr((string) ($actor['name'] ?? ''), 0, 150) ?: null,
            'actor_email' => mb_substr((string) ($actor['email'] ?? ''), 0, 150) ?: null,
            'actor_role' => mb_substr((string) ($actor['role'] ?? ''), 0, 50) ?: null,
            'ip' => $actor['ip'] ?? null,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /*  Read models                                                        */
    /* ------------------------------------------------------------------ */

    public function listPayload(array $f): array
    {
        $status = $f['status'] ?? 'submitted';
        $search = trim((string) ($f['search'] ?? ''));
        $perPage = min(100, max(10, (int) ($f['per_page'] ?? 25)));

        $base = IncentiveClaim::query();
        if (!empty($f['department'])) {
            $base->where('department', $f['department']);
        }
        if (!empty($f['from'])) {
            $base->whereDate('submitted_at', '>=', $f['from']);
        }
        if (!empty($f['to'])) {
            $base->whereDate('submitted_at', '<=', $f['to']);
        }
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('claim_code', 'like', "%{$search}%")
                  ->orWhere('period', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('items.candidate', fn($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('items', fn($i) => $i->where('invoice_no', 'like', "%{$search}%")->orWhere('payroll_regcode', 'like', "%{$search}%"));
            });
        }

        $counts = (clone $base)->select('status', DB::raw('COUNT(*) as total'), DB::raw('SUM(immediate_payout_60_percent) as amount'))
            ->groupBy('status')->get()->keyBy('status');
        $countMap = ['all' => (int) $counts->sum('total')];
        $amountMap = [];
        foreach (array_keys(self::STATUS) as $s) {
            $countMap[$s] = (int) ($counts[$s]->total ?? 0);
            $amountMap[$s] = round((float) ($counts[$s]->amount ?? 0), 2);
        }

        $query = (clone $base)->with([
            'user:id,name,email,designation,parent_id',
            'user.parent:id,name',
            'items:id,incentive_claim_id,pipeline_id,candidate_id',
            'items.pipeline:id,owner',
            'items.candidate:id,name',
            'actions',
        ]);
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $page = $query->orderByRaw("CASE status WHEN 'submitted' THEN 1 WHEN 'accounts_verified' THEN 2 WHEN 'approved' THEN 3 WHEN 'paid' THEN 4 ELSE 5 END")
            ->orderBy('id', $status === 'submitted' ? 'asc' : 'desc')
            ->paginate($perPage, ['*'], 'page', max(1, (int) ($f['page'] ?? 1)));

        return [
            'counts' => $countMap,
            'amounts' => $amountMap,
            'statuses' => array_map(fn($v) => ['label' => $v[0], 'tone' => $v[1]], self::STATUS),
            'data' => $page->getCollection()->map(fn($c) => $this->summary($c))->values(),
            'pagination' => [
                'page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ],
        ];
    }

    public function detailPayload(int $id): ?array
    {
        $claim = IncentiveClaim::with([
            'user:id,name,email,contact,designation,parent_id,software_category',
            'user.parent:id,name,parent_id',
            'user.parent.parent:id,name',
            'items.pipeline.position.findClientGet',
            'items.pipeline.client',
            'items.pipeline.ownerUser:id,name,parent_id',
            'items.candidate',
            'actions',
            'parentClaim:id,claim_code,status,period,gross_claim_amount',
            'payoutLogs',
        ])->find($id);
        if (!$claim) {
            return null;
        }

        $holdDays = (new OnroleIncentiveCalculator($claim->software_category ?: 'onrole'))->settings()['hold_days'];
        $release = IncentiveClaim::where('parent_claim_id', $claim->id)->latest('id')->first(['id', 'claim_code', 'status', 'gross_claim_amount', 'submitted_at']);

        $pipelineIds = $claim->items->pluck('pipeline_id')->filter()->unique()->values();
        $otherClaims = IncentiveClaimItem::with('claim:id,claim_code,status,user_id,submitted_at', 'claim.user:id,name')
            ->whereIn('pipeline_id', $pipelineIds)
            ->where('incentive_claim_id', '!=', $claim->id)
            ->get()
            ->groupBy('pipeline_id');

        $histories = $this->histories($claim->items->pluck('pipeline')->filter());

        return [
            'claim' => array_merge($this->summary($claim), [
                'software_category' => $claim->software_category,
                'claimed_candidate_count' => (int) $claim->claimed_candidate_count,
                'recruiter_remarks' => $claim->recruiter_remarks,
                'accounts_remarks' => $claim->accounts_remarks,
                'admin_remarks' => $claim->admin_remarks,
                'payment_reference' => $claim->payment_reference,
                'verified_at' => $this->dt($claim->accounts_verified_at),
                'approved_at' => $this->dt($claim->approved_at),
                'rejected_at' => $this->dt($claim->rejected_at),
                'paid_at' => $this->dt($claim->paid_at),
                'hold' => $claim->department === 'onrole' && $claim->claim_cycle !== 'retention_release' ? [
                    'amount' => (float) $claim->hold_balance_40_percent,
                    'days' => $holdDays,
                    'releasable_from' => $claim->submitted_at ? $claim->submitted_at->copy()->addDays($holdDays)->format('d M Y') : null,
                    'release_claim' => $release ? ['code' => $release->claim_code, 'status' => $this->statusLabel($release->status), 'amount' => (float) $release->gross_claim_amount] : null,
                ] : null,
                'parent_claim' => $claim->parentClaim ? [
                    'id' => $claim->parentClaim->id,
                    'code' => $claim->parentClaim->claim_code,
                    'period' => $claim->parentClaim->period,
                    'status' => $this->statusLabel($claim->parentClaim->status),
                    'gross' => (float) $claim->parentClaim->gross_claim_amount,
                ] : null,
            ]),
            'claimant' => [
                'id' => $claim->user->id ?? null,
                'name' => $claim->user->name ?? 'Unknown',
                'email' => $claim->user->email ?? null,
                'contact' => $claim->user->contact ?? null,
                'designation' => $claim->user->designation ?? null,
                'reports_to' => $claim->user->parent->name ?? null,
                'senior' => $claim->user->parent->parent->name ?? null,
            ],
            'items' => $claim->items->map(fn($item) => $this->item($claim, $item, $otherClaims[$item->pipeline_id] ?? collect(), $histories))->values(),
            'timeline' => $claim->actions->map(fn($a) => $this->actionRow($a))->values(),
            'allowed_actions' => $this->allowedActions($claim->status),
        ];
    }

    public function allowedActions(string $status): array
    {
        $out = [];
        foreach (self::ACTIONS as $key => $r) {
            if (in_array($status, $r['from'], true)) {
                $out[] = ['action' => $key, 'level' => $r['level'], 'remarks_required' => $r['remarks']];
            }
        }
        return $out;
    }

    public function statusLabel(?string $status): string
    {
        return self::STATUS[$status][0] ?? ucfirst(str_replace('_', ' ', (string) $status));
    }

    /* ------------------------------------------------------------------ */

    private function summary(IncentiveClaim $c): array
    {
        $own = 0;
        $team = 0;
        foreach ($c->items as $it) {
            if ($it->pipeline && (int) $it->pipeline->owner === (int) $c->user_id) {
                $own++;
            } else {
                $team++;
            }
        }
        if ($c->claim_cycle === 'retention_release') {
            $type = 'Held amount release';
        } elseif ($c->claim_cycle === 'onetime_quarterly') {
            $type = 'One-time quarterly bonus';
        } elseif ($own && $team) {
            $type = 'Recruiter + Manager';
        } elseif ($team) {
            $type = 'Manager claim';
        } else {
            $type = 'Recruiter claim';
        }

        $byAction = $c->relationLoaded('actions') ? $c->actions->keyBy('action') : collect();
        $who = fn($k) => isset($byAction[$k]) ? ['name' => $byAction[$k]->actor_name, 'at' => $this->dt($byAction[$k]->created_at), 'source' => $byAction[$k]->actor_source] : null;
        $last = $c->relationLoaded('actions') ? $c->actions->last() : null;

        return [
            'id' => $c->id,
            'code' => $c->claim_code,
            'department' => $c->department,
            'cycle' => $c->claim_cycle,
            'period' => $c->period,
            'period_label' => $this->periodLabel($c->period),
            'status' => $c->status,
            'status_label' => $this->statusLabel($c->status),
            'status_tone' => self::STATUS[$c->status][1] ?? 'grey',
            'claim_type' => $type,
            'own_candidates' => $own,
            'team_candidates' => $team,
            'claimant' => [
                'name' => $c->user->name ?? 'Unknown',
                'designation' => $c->user->designation ?? null,
                'reports_to' => $c->user->parent->name ?? null,
            ],
            'candidate_names' => $c->items->map(fn($i) => $i->candidate->name ?? null)->filter()->take(3)->values(),
            'gross' => (float) $c->gross_claim_amount,
            'payable_now' => (float) $c->immediate_payout_60_percent,
            'hold' => (float) $c->hold_balance_40_percent,
            'submitted_at' => $this->dt($c->submitted_at ?? $c->created_at),
            'verified_by' => $who('verified'),
            'approved_by' => $who('approved'),
            'rejected_by' => $who('rejected'),
            'paid_by' => $who('paid'),
            'last_action' => $last ? $this->actionRow($last) : null,
        ];
    }

    private function item(IncentiveClaim $claim, IncentiveClaimItem $item, $others, array $histories): array
    {
        $p = $item->pipeline;
        $cand = $item->candidate;
        $snap = is_array($item->verification_snapshot) ? $item->verification_snapshot : [];
        $isOwn = $p && (int) $p->owner === (int) $claim->user_id;

        $client = $p ? ($p->client->company_name ?? $p->client->name ?? $p->position->findClientGet->company_name ?? $p->position->findClientGet->name ?? null) : null;

        $row = [
            'item_id' => $item->id,
            'pipeline_id' => $item->pipeline_id,
            'candidate' => [
                'name' => $cand->name ?? 'N/A',
                'mobile' => $this->mask($cand->mobile ?? null, 3),
                'aadhaar' => $this->mask(preg_replace('/\D/', '', (string) ($cand->aadhar_card ?? '')), 4),
            ],
            'client' => $client,
            'position' => $p->position->position_name ?? null,
            'joining_date' => $p && $p->joining_date ? Carbon::parse($p->joining_date)->format('d M Y') : null,
            'recruiter' => $p->ownerUser->name ?? null,
            'claimed_as' => $isOwn ? 'Recruiter (own candidate)' : 'Manager (team candidate of ' . ($p->ownerUser->name ?? 'recruiter') . ')',
            'claimed_role' => $isOwn ? 'recruiter' : 'manager',
            'type' => $item->claim_type === 'onetime' ? 'One-time' : ($claim->department === 'offrole' ? 'Temp' : null),
            'amount' => (float) $item->total_item_amount,
            'invoice_no' => $item->invoice_no ?: ($p->invoice_no ?? null),
            'other_claims' => $others->map(fn($o) => [
                'code' => $o->claim->claim_code ?? null,
                'claimant' => $o->claim->user->name ?? null,
                'role' => $o->claim && $p && (int) $o->claim->user_id === (int) $p->owner ? 'Recruiter' : 'Manager',
                'status' => $this->statusLabel($o->claim->status ?? null),
                'amount' => (float) $o->total_item_amount,
                'submitted_at' => $o->claim ? $this->dt($o->claim->submitted_at) : null,
            ])->values(),
            'history' => $histories[($p->candidate_id ?? 0) . '_' . ($p->position_id ?? 0)] ?? [],
        ];

        if ($claim->department === 'onrole') {
            $row['calculation'] = [
                'actual_ctc' => $snap['actual_ctc'] ?? null,
                'management_fee' => $snap['management_fee'] ?? null,
                'countable_ctc' => $snap['countable_ctc'] ?? (float) $item->candidate_ctc,
                'lpa' => $snap['lpa'] ?? round(((float) $item->candidate_ctc) / 100000, 2),
                'formula' => $snap['formula'] ?? null,
                'slab' => $snap['slab_label'] ?? null,
                'role' => $snap['role'] ?? ($isOwn ? 'recruiter' : 'manager'),
            ];
            $inv = $snap['invoice'] ?? null;
            $row['invoice_at_claim'] = $inv ? [
                'found' => (bool) ($inv['found'] ?? false),
                'pending_amount' => $inv['pending_amount'] ?? null,
                'invoice_amount' => $inv['invoice_amount'] ?? null,
                'company' => $inv['company_name'] ?? null,
                'checked_at' => $snap['checked_at'] ?? null,
            ] : null;
        } elseif ($item->claim_type === 'onetime') {
            $inv = $snap['invoice'] ?? null;
            $row['onetime'] = [
                'slab' => $snap['slab_label'] ?? null,
                'role' => $snap['role'] ?? ($isOwn ? 'recruiter' : 'manager'),
                'checked_at' => $snap['checked_at'] ?? null,
            ];
            $row['invoice_at_claim'] = $inv ? [
                'found' => (bool) ($inv['found'] ?? false),
                'pending_amount' => $inv['pending_amount'] ?? null,
                'invoice_amount' => $inv['invoice_amount'] ?? null,
                'company' => $inv['company_name'] ?? null,
                'checked_at' => $snap['checked_at'] ?? null,
            ] : null;
        } else {
            $row['payroll'] = [
                'regcode' => $item->payroll_regcode,
                'client' => $item->payroll_client_name,
                'basis' => $item->eligibility_basis,
                'reason' => $snap['reason'] ?? null,
                'window' => $snap['window'] ?? null,
                'checked_at' => $snap['checked_at'] ?? null,
            ];
        }

        return $row;
    }

    /** Pipeline history (sourcing → interview → offer → joining) per candidate+position, oldest first. */
    private function histories($pipelines): array
    {
        $pipelines = collect($pipelines);
        if ($pipelines->isEmpty()) {
            return [];
        }
        $rows = History::with(['createBy:id,name', 'changeBy:id,name'])
            ->whereIn('candidate_id', $pipelines->pluck('candidate_id')->filter()->unique())
            ->whereIn('position_id', $pipelines->pluck('position_id')->filter()->unique())
            ->orderBy('id')
            ->limit(500)
            ->get();

        $out = [];
        foreach ($rows as $h) {
            $key = $h->candidate_id . '_' . $h->position_id;
            $detail = [];
            if (!empty($h->interview_date)) {
                $detail[] = 'Interview ' . Carbon::parse($h->interview_date)->format('d M Y');
            }
            if (!empty($h->joining_date)) {
                $detail[] = 'Joining ' . Carbon::parse($h->joining_date)->format('d M Y');
            }
            if (!empty($h->offerd_ctc)) {
                $detail[] = 'CTC ₹' . number_format((float) $h->offerd_ctc);
            }
            $out[$key][] = [
                'at' => $this->dt($h->created_at),
                'type' => ucwords((string) ($h->type ?? $h->history_type ?? 'update')),
                'stage' => ucwords((string) ($h->stage ?? $h->status ?? '')),
                'detail' => implode(' · ', $detail),
                'by' => $h->changeBy->name ?? $h->createBy->name ?? null,
            ];
        }
        return $out;
    }

    private function actionRow(IncentiveClaimAction $a): array
    {
        return [
            'action' => $a->action,
            'label' => self::ACTION_LABELS[$a->action] ?? ucfirst($a->action),
            'from' => $a->from_status ? $this->statusLabel($a->from_status) : null,
            'to' => $a->to_status ? $this->statusLabel($a->to_status) : null,
            'remarks' => $a->remarks,
            'payment_reference' => $a->payment_reference,
            'by' => $a->actor_name,
            'email' => $a->actor_email,
            'role' => $a->actor_role,
            'source' => $a->actor_source === 'payroll' ? 'Payroll (Accounts)' : 'WF Plus',
            'at' => $this->dt($a->created_at),
        ];
    }

    private function periodLabel(?string $period): string
    {
        if (!$period) {
            return '';
        }
        if (preg_match('/^(\d{4})-Q([1-4])$/', $period, $m)) {
            return 'Q' . $m[2] . ' ' . $m[1];
        }
        try {
            return Carbon::createFromFormat('Y-m-d', $period . '-01')->format('M Y');
        } catch (\Throwable $e) {
            return $period;
        }
    }

    private function dt($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d M Y, h:i A') : null;
    }

    private function mask(?string $value, int $visible): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $len = mb_strlen($value);
        return $len <= $visible ? $value : str_repeat('•', min(8, $len - $visible)) . mb_substr($value, -$visible);
    }
}
