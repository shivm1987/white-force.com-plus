<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'client_id',
        'invoice_date',
        'month_year',
        'total_amount',
        'received_amount',
        'billed_headcount',
        'payment_status',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function candidates()
    {
        return $this->hasMany(InvoiceCandidate::class, 'client_invoice_id');
    }
}
