<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class MoneyTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'customer_id',
        'amount_sent',
        'inc_charge',
        'rate',
        'type',
        'title',
        'first_name',
        'middle_name',
        'surname',
        'relation',
        'rel_title',
        'rel_first_name',
        'rel_middle_name',
        'rel_surname',
        'bank',
        'branch',
        'sort_code',
        'account_no',
        'collection_station',
        'receiver_tel',
        'amount_rs',
        'reason',
        'special_instructions',
        'date',
        'cash_in_office',
        'cash_in_bank',
        'bank_tranfer',
        'cheque',
        'total_out_standing',
        'regular',
        'nxt_day',
        'nxt_day_charge',
        'supplier',
        'method',
        'supplier_rate',
        'status',
        'iban',
        'pins',
        'beneficiary_id',
        'dst_country'
    ];

    protected $with = [
        'customer',
        'customerPins',
        'beneficiary'
    ];

    public function previousCustomerDetail()
    {
        return $this->hasMany(PreviousCustDetail::class, 'customer_id', 'customer_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'tran_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cheques()
    {
        return $this->hasMany(Cheque::class, 'tran_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function customerPins()
    {
        return $this->hasMany(Pin::class, 'tran_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier', 'supplier_name');
    }

    public function stationData()
    {
        return $this->belongsTo(CollectionStation::class, 'collection_station', 'station');
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }
}
