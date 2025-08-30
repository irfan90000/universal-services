<?php

namespace App\Imports;

use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PaymentImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        $date = new Date();
        foreach ($rows as $row) {
            if (is_int($row['id']) && is_int($row['customerid'])) {
                Payment::updateOrCreate(
                    [
                        'id' => $row['id']
                    ],
                    ['id' => $row['id'] == 'NULL' || $row['id'] == null ? null : Str::of($row['id'])->trim(),
                        'customer_id' => $row['customerid'] == null ? null : Str::of($row['customerid'])->trim(),
                        'amount' => $row['amount'] == null ? null : Str::of($row['amount'])->trim(),
                        'cash_office' => $row['cashoffice'] == null ? null : Str::of($row['cashoffice'])->trim(),
                        'cash_bank' => $row['cashbank'] == null ? null : Str::of($row['cashbank'])->trim(),
                        'bank_transfer' => $row['banktransfer'] == null ? null : Str::of($row['banktransfer'])->trim(),
                        'cheque' => $row['cheque'] == null ? null : Str::of($row['cheque'])->trim(),
                        'type' => $row['type'] == null ? null : Str::of($row['type'])->trim(),
                        'date_paid' => $row['datepaid'] == 'NULL' || $row['datepaid'] == null ? null : Carbon::createFromFormat('m/d/Y', Str::of($row['datepaid'])->trim()),
                        'paid_by' => $row['paidby'] == null ? null : Str::of($row['paidby'])->trim(),
                        'received_by' => $row['receivedby'] == null ? null : Str::of($row['receivedby'])->trim(),
                        'tran_id' => $row['tranid'] == 'NULL' || $row['tranid'] == null ? null : Str::of($row['tranid'])->trim(),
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
