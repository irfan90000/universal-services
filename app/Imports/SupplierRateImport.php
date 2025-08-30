<?php

namespace App\Imports;

use App\Models\Lookup;
use App\Models\Rate;
use App\Models\Supplier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SupplierRateImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (env('DB_CONNECTION') == 'pgsql') {
                $supplier = Supplier::where('supplier_name', 'ILIKE', '%' . $row['supplier'] . '%')->first();
            } else {
                $supplier = Supplier::Where('supplier_name', 'LIKE', '%' . $row['supplier'] . '%')->first();
            }

            if ($supplier) {
                Rate::updateOrCreate(
                    [
                        'id' => $row['id'],
                    ],
                    [
                        'id' => $row['id'],
                        'rate' => $row['rate'],
                        'supplier_id' => $supplier->id,
                        'country' => $row['country'],
                        'currency' => $row['currency'],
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
        return 100;
    }
}
