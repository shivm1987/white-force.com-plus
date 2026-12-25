<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NsdcCallingSheets extends Model
{
    use HasFactory;
    protected $table = 'nsdc_calling_sheets';
    protected $fillable = [
        'name',
        'contact',
        'status',
        'from_website',
        'lead_type',
        'manager_id',
        'created_by',
        'software_category',
        'excel_id',
    ];

    public  function GetUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
