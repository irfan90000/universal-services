<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'country',
        'supplier_id',
        'currency',
        'rate'
    ];

    protected $with = [
        'countryData',
        'currencyData'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function countryData()
    {
        return $this->belongsTo(Lookup::class, 'country', 'slug');
    }

    public function currencyData()
    {
        return $this->belongsTo(Lookup::class, 'currency', 'slug');
    }

}
