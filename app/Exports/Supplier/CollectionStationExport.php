<?php

namespace App\Exports\Supplier;

use App\Models\CollectionStation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CollectionStationExport implements FromCollection, WithHeadings, WithMapping
{
    private $supplier_id;

    /**
     * CollectionStationExport constructor.
     * @param $supplier_id
     */
    public function __construct($supplier_id)
    {
        $this->supplier_id = $supplier_id;
    }


    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return CollectionStation::where('supplier_id', $this->supplier_id)->get();
    }

    public function map($station): array
    {
        return [
            $station->id,
            $station->name,
            $station->station,
            $station->phone1,
        ];
    }

    public function headings(): array
    {
        return [
            'id',
            'name',
            'station',
            'phone1',
        ];
    }
}
