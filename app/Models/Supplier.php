<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Builder\Class_;

class Supplier extends Model
{
    use HasFactory;

    public $incrementing = true;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'supplier_name',
        'address1',
        'address2',
        'town',
        'county',
        'postcode',
        'tel1',
        'tel2',
        'email',
        'status',
        'type',
        'acc',
        'sort',
        'active'
    ];

    /**
     * @param array $options
     * Check if id is exists then unset id
     * @return bool|void
     */
    public function saveSupplier(array $options = [])
    {
        if (!isset($options['id']) || $options['id'] == null) {
            unset($options['id']);
        }
        parent::save($options);
    }

    public function rates()
    {
        return $this->hasMany(Rate::class);
    }
}

