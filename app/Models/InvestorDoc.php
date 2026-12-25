<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\InvestorSection;

class InvestorDoc extends Model
{
    protected $table = 'investor_doc';

    public function investorUpdate()
    {
        return $this->belongsTo(InvestorSection::class, 'section_id');
    }
}
