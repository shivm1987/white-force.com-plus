<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NsdcExcelSheets extends Model
{
    protected $table = 'nsdc_calling_sheet_excels';
    protected $fillable = [
        'name',
        'software_category',
        'created_by',
        'software_category',
    ];

    public  function GetUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
