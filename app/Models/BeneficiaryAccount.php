<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeneficiaryAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'customer_id',
        'bank',
        'branch',
        'sort_code',
        'account_no',
        'type',
        'collection_station',
    ];
}
