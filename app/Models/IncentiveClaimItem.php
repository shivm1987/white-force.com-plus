<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncentiveClaimItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'incentive_claim_id',
        'pipeline_id',
        'claim_type',
        'candidate_id',
        'client_invoice_id',
        'candidate_ctc',
        'is_invoice_matched',
        'is_new_company_closure',
        'is_hr_coordination',
        'hr_coordination_user_id',
        'monthly_claim_amount',
        'quarterly_claim_amount',
        'new_closure_amount',
        'hr_coordination_amount',
        'total_item_amount',
        'invoice_match_status',
        'payroll_user_id',
        'payroll_client_id',
        'payroll_client_name',
        'payroll_regcode',
        'aadhaar_hash',
        'eligibility_basis',
        'invoice_no',
        'verification_snapshot',
    ];

    protected $casts = [
        'verification_snapshot' => 'array',
    ];

    public function claim()
    {
        return $this->belongsTo(IncentiveClaim::class, 'incentive_claim_id');
    }

    public function pipeline()
    {
        return $this->belongsTo(Pipeline::class, 'pipeline_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function invoice()
    {
        return $this->belongsTo(ClientInvoice::class, 'client_invoice_id');
    }

    public function hrCoordinationUser()
    {
        return $this->belongsTo(User::class, 'hr_coordination_user_id');
    }
}
