<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionStation extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'supplier_id',
        'station',
        'name',
        'address_line1',
        'address_line2',
        'address_line3',
        'phone1',
        'phone2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}

