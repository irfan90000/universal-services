<?php

namespace App\Exports\Reports;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

class TransferExport implements FromView
{
    use Exportable;
    private $transfers;

    /**
     * TransferExport constructor.
     * @param Builder $transfers
     */
    public function __construct(Builder $transfers)
    {
        $this->transfers = $transfers;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Money Transfers';
    }

    /**
     * Making excel sheet by sending on blade view
     * @return View
     */
    public function view(): View
    {
        $totalAmountSent = $this->transfers->sum('amount_sent');
        $totalAmountRs = $this->transfers->sum('amount_rs');

        return view('reports.money-transfer', [
            'transfers' => $this->transfers->get(),

            'total_amount_sent' => $totalAmountSent,
            'total_amount_rs' => $totalAmountRs
        ]);
    }
}
