<?php

namespace App\Exports\Transfer;

use App\Models\MoneyTransfer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomerTransferExport implements FromCollection, WithMapping, WithHeadings
{
    private $customer_id;

    /**
     * CustomerTransferExport constructor.
     * @param $customer_id
     */
    public function __construct($customer_id)
    {
        $this->customer_id = $customer_id;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return MoneyTransfer::where('customer_id', $this->customer_id)->get();
    }

    /**
     * @param mixed $transfer
     * @return array
     */
    public function map($transfer): array
    {
        return [
            $transfer->id,
            $transfer->date,
            $transfer->amount_sent,
            $transfer->first_name ." ". $transfer->surname,
            $transfer->status,
        ];
    }

    /**
     * @return array|string[]
     */
    public function headings(): array
    {
        return [
            'ID',
            'Date',
            'Amount',
            'Receiver',
            'Status',
        ];
    }
}
