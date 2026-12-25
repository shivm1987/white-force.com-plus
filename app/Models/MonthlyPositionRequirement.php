<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyPositionRequirement extends Model
{
    use HasFactory;

    protected $table = 'monthly_position_requirements';

    protected $fillable = [
        'user_id',
        'software_category',
        'month',
        'date',
        'company_name',
        'client_id',
        'position_name',
        'position_count',
        'position_closed',
        'backlog_position',
        'remarks',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
