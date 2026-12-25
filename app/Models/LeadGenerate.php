<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadGenerate extends Model
{
    protected $table = 'alloted_lead';
    protected $fillable = ['wira_call_histories_id', 'added_by', 'alloted_to', 'lead_type', 'candidate_id'];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function allotedUser()
    {
        return $this->belongsTo(User::class, 'alloted_to');
    }

    public function wiraCallHistory()
    {
        return $this->belongsTo(
            WiraCallHistory::class,
            'wira_call_histories_id'
        );
    }
}
