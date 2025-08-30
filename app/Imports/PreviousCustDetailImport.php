<?php

namespace App\Imports;

use App\Models\PreviousCustDetail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PreviousCustDetailImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{

    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (is_int($row['id'])) {
                PreviousCustDetail::updateOrCreate(
                    [
                        'id' => $row['id']
                    ],
                    [
                        'id' => $row['id'],
                        'customer_id' => trim($row['customerid']) == '' ? null : Str::of($row['customerid'])->trim(),
                        'house_no' => trim($row['houseno']) == '' ? null : Str::of($row['houseno'])->trim(),
                        'address1' => trim($row['address1']) == '' ? null : Str::of($row['address1'])->trim(),
                        'address2' => trim($row['address2']) == '' ? null : Str::of($row['address2'])->trim(),
                        'town' => trim($row['town']) == '' ? null : Str::of($row['town'])->trim(),
                        'county' => trim($row['county']) == '' ? null : Str::of($row['county'])->trim(),
                        'post_code' => trim($row['postcode']) == '' ? null : Str::of($row['postcode'])->trim(),
                        'home_no' => trim($row['homeno']) == 'NULL' || trim($row['homeno']) == '' ? null : Str::of($row['homeno'])->trim(),
                        'mobile_no' => trim($row['mobileno']) == 'NULL' || trim($row['mobileno']) == '' ? null : Str::of($row['mobileno'])->trim(),
                        'work_no' => trim($row['workno']) == 'NULL' || trim($row['workno']) == '' ? null : Str::of($row['workno'])->trim(),
                        'email_address' => trim($row['email_address']) == 'NULL' || trim($row['email_address']) == '' ? null : Str::of($row['email_address'])->trim(),
                    ]);
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
