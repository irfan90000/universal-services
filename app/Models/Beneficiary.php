<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'first_name',
        'customer_id',
        'middle_name',
        'last_name',
        'surname',
        'country',
        'city',
        'state',
        'phone',
        'email',
        'relation',
        'rel_title',
        'rel_first_name',
        'rel_middle_name',
        'rel_surname',
        'dob',
        'pob',
        'type'
    ];
}
