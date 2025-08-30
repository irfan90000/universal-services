<?php

namespace App\Imports;

use App\Models\Supplier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SupplierImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            if (is_int($row['supplierid'])) {
                Supplier::updateOrCreate(
                    [
                        'id' => $row['supplierid']
                    ],
                    [
                        'id' => trim($row['supplierid']) == '' ? null : Str::of($row['supplierid'])->trim(),
                        'supplier_name' => trim($row['suppliername']) == '' ? null : Str::of($row['suppliername'])->trim(),
                        'address1' => trim($row['address1']) == 'NULL' || trim($row['address1']) == '' ? null : Str::of($row['address1'])->trim(),
                        'address2' => trim($row['address2']) == 'NULL' || trim($row['address2']) == '' ? null : Str::of($row['address2'])->trim(),
                        'town' => trim($row['town']) == 'NULL' || trim($row['town']) == '' ? null : Str::of($row['town'])->trim(),
                        'county' => trim($row['county']) == 'NULL' || trim($row['county']) == '' ? null : Str::of($row['county'])->trim(),
                        'postcode' => trim($row['postcode']) == 'NULL' || trim($row['postcode']) == '' ? null : Str::of($row['postcode'])->trim(),
                        'tel1' => trim($row['tel1']) == '' ? null : ((substr($row['tel1'], 0, 1)) != '0' ? ('0' . $row['tel1']) : (Str::of($row['tel1'])->trim())),
                        'tel2' => trim($row['tel2']) == '' ? null : ((substr($row['tel2'], 0, 1)) != '0' ? ('0' . $row['tel2']) : (Str::of($row['tel1'])->trim())),
                        'email' => trim($row['email']) == 'NULL' || trim($row['email']) == '' ? null : Str::of($row['email'])->trim(),
                        'type' => trim($row['type']) == 'NULL' || trim($row['type']) == '' ? 'Money' : Str::of($row['type'])->trim(),
                        'acc' => trim($row['acc']) == 'NULL' || trim($row['acc']) == '' ? null : Str::of($row['acc'])->trim(),
                        'sort' => trim($row['sort']) == 'NULL' || trim($row['sort']) == '' ? null : Str::of($row['sort'])->trim(),
                        'active' => Str::of($row['suppliername'])->trim() == 'Ria' ? true : false,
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
