<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewImportCandidate extends Model
{
    use HasFactory;
    protected $table = 'new_import_candidates';
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'designation',
        'location',
        'created_by',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

  
}
