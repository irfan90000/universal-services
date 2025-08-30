<?php

namespace App\Imports;

use App\Models\CollectionStation;

use App\Models\Supplier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CollectionStationImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        $supplier = Supplier::where('supplier_name', 'Universal Services')->first();
        foreach ($rows as $row) {
            if (is_int($row['id'])) {
                CollectionStation::updateOrCreate([
                    'id' => $row['id']
                ],
                    [
                        'id' => intval($row['id']),
                        'supplier_id' => trim($row['supplierid']) == 'NULL' || trim($row['supplierid']) == '1' ? $supplier->id : intval($row['supplierid']),
                        'station' => trim($row['station']) == 'NULL' || trim($row['station']) == '' ? null : Str::of($row['station'])->trim(),
                        'name' => trim($row['name']) == 'NULL' || trim($row['name']) == '' ? null : Str::of($row['name'])->trim(),
                        'address_line1' => trim($row['addressline1']) == 'NULL' || trim($row['addressline1']) == '' ? null : Str::of($row['addressline1'])->trim(),
                        'address_line2' => trim($row['addressline2']) == 'NULL' || trim($row['addressline2']) == '' ? null : Str::of($row['addressline2'])->trim(),
                        'address_line3' => trim($row['addressline3']) == 'NULL' || trim($row['addressline3']) == '' ? null : Str::of($row['addressline3'])->trim(),
                        'phone1' => trim($row['phone1']) == 'NULL' || trim($row['phone1']) == '' ? null : Str::of($row['phone1'])->trim(),
                        'phone2' => trim($row['phone2']) == 'NULL' || trim($row['phone2']) == '' ? null : Str::of($row['phone2'])->trim(),
                    ]);
            }
        }
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
