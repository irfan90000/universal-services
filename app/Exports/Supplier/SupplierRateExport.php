<?php

namespace App\Exports\Supplier;

use App\Models\Rate;
use App\Models\Supplier;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SupplierRateExport implements FromCollection, WithHeadings, WithMapping
{
    private $supplierId;

    /**
     * SupplierRateExport constructor.
     * @param $supplierId
     */
    public function __construct($supplierId)
    {
        $this->supplierId = $supplierId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Rate::where('supplier_id', $this->supplierId)->get();
    }

    /**
     * @param mixed $rate
     * @return array
     */
    public function map($rate): array
    {
        return [
            $rate->id,
            $rate->rate,
            $rate->supplier->supplier_name,
            $rate->country,
            $rate->currency
        ];
    }

    /**
     * @return array|string[]
     */
    public function headings(): array
    {
        return [
            'id',
            'rate',
            'supplier',
            'country',
            'currency'
        ];
    }
}
