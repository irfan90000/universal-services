<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lookup extends Model
{
    use HasFactory;

    public $incrementing = true;

    protected $fillable = [
        'parent_type',
        'type',
        'value',
        'slug',
        'order',
        'enable',
    ];

    public function moneyTransferTitle()
    {
        return $this->hasOne(MoneyTransfer::class, 'title', 'value');
    }

    public function moneyTransferType()
    {
        return $this->hasOne(MoneyTransfer::class, 'type', 'value');
    }

    public function moneyTransferBank()
    {
        return $this->hasOne(MoneyTransfer::class, 'bank', 'value');
    }

    public function moneyTransferReason()
    {
        return $this->hasOne(MoneyTransfer::class, 'reason', 'value');
    }

    public function moneyTransferRelation()
    {
        return $this->hasOne(MoneyTransfer::class, 'relation', 'value');
    }

    public function moneyTransferRelTitle()
    {
        return $this->hasOne(MoneyTransfer::class, 'rel_title', 'value');
    }

    public function customerTitle()
    {
        return $this->hasOne(Customer::class, 'title', 'value');
    }
}
