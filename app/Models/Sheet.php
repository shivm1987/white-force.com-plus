<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sheet extends Model
{
    protected $table = "calling_sheets";

    protected $fillable = [
        'company_name',
        'candidate_name',
        'mobile',
        'position',
        'status',
        'reference',
        'location',
        'feedback',
    ];

    public  function GetUser()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function pipeline()
    {
        return $this->hasMany(Pipeline::class, 'created_by');
    }

    public function wiraCalls()
    {
        return $this->hasMany(WiraCallHistory::class, 'calling_sheet_id')->orderBy('id', 'desc');
    }


}