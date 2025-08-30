<?php

namespace App\Exports\Reports;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

class TotalOutstandingsExport implements FromView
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
        return 'Total Outstanding';
    }

    /**
     * Making excel sheet by sending on blade view
     * @return View
     */
    public function view(): View
    {
        return view('reports.total-outstanding-report', [
            'transfers' => $this->transfers->get(),
        ]);
    }
}
