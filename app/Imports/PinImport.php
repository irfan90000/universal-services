<?php

namespace App\Imports;

use App\Models\Pin;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PinImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (is_int($row['id'])) {
                Pin::updateOrCreate(
                    ['id' => $row['id']],
                    [
                        'id' => $row['id'] == null ? null : Str::of($row['id'])->trim(),
                        'cust_id' => $row['custid'] == null ? null : Str::of($row['custid'])->trim(),
                        'tran_id' => $row['tranid'] == null ? null : Str::of($row['tranid'])->trim(),
                        'pin' => $row['pin'] == null ? null : Str::of($row['pin'])->trim(),
                    ]
                );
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
