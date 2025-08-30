<?php

namespace App\Imports;

use App\Models\Cheque;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ChequeImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        $date = new Date();
        foreach ($rows as $row) {
            if (is_int($row['id'])) {
                Cheque::updateOrCreate(
                    ['id' => $row['id']],
                    [$row['id'] == null ? null : Str::of($row['id'])->trim(),
                        'cust_id' => $row['custid'] == null ? null : Str::of($row['custid'])->trim(),
                        'tran_id' => $row['tranid'] == null ? null : Str::of($row['tranid'])->trim(),
                        'amount' => $row['amount'] == null ? null : Str::of($row['amount'])->trim(),
                        'bank_name' => $row['bankname'] == null ? null : Str::of($row['bankname'])->trim(),
                        'cheque_no' => $row['chequeno'] == null ? null : Str::of($row['chequeno'])->trim(),
                        'chq_date' => $row['chqdate'] == null ? null : Str::of($row['chqdate'])->trim(),
                    ]
                );
            }
        }
    }

    public
    function headingRow(): int
    {
        return 1;
    }

    public
    function chunkSize(): int
    {
        return 1000;
    }
}
