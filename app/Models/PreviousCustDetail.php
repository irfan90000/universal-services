<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreviousCustDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'customer_id',
        'house_no',
        'address1',
        'address2',
        'town',
        'county',
        'post_code',
        'home_no',
        'mobile_no',
        'work_no',
        'email_address'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
