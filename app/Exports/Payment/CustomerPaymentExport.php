<?php

namespace App\Exports\Payment;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomerPaymentExport implements FromCollection, WithMapping, WithHeadings
{
    private $customer_id;

    /**
     * CustomerPaymentExport constructor.
     * @param $customer_id
     */
    public
    function __construct($customer_id)
    {
        $this->customer_id = $customer_id;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Payment::where('customer_id', $this->customer_id)->get();
    }

    public function map($payment): array
    {
        return [
            $payment->id,
            $payment->type,
            $payment->amount,
            $payment->date_paid,
            $payment->customer->first_name . " " . $payment->customer->surname,
            $payment->tran_id,
        ];
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Type',
            'Amount',
            'Paid Date',
            'Paid By',
            'Tran ID'
        ];
    }

}
