<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'customer_id',
        'amount',
        'cash_office',
        'cash_bank',
        'bank_transfer',
        'cheque',
        'type',
        'date_paid',
        'paid_by',
        'received_by',
        'tran_id'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

}
