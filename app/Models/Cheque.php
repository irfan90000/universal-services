<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cheque extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'cust_id',
        'tran_id',
        'amount',
        'bank_name',
        'cheque_no',
        'chq_date',
    ];
}

