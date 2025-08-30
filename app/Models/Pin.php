<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pin extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'cust_id',
        'tran_id',
        'pin'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'id');
    }

    public function moneyTransfer()
    {
        return $this->belongsTo(MoneyTransfer::class, 'tran_id', 'id');
    }
}
