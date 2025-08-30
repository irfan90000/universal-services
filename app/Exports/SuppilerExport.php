<?php

namespace App\Exports;

use App\Models\Supplier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromQuery;

class SuppilerExport implements FromCollection, WithHeadings
{
    // TODO: Implement collection() method.

    public function collection()
    {
        return Supplier::all();
    }

    public function headings(): array
    {
        return [
            'SupplierID',
            'SupplierName',
            'Address1',
            'Address2',
            'Town',
            'County',
            'PostCode',
            'Tel1',
            'Tel2',
            'Email',
            'Rate',
            'Type',
            'Acc',
            'sort',
            'Created_at',
            'Updated_at'
        ];
    }
}
