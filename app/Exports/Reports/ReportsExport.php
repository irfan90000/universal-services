<?php


namespace App\Exports\Reports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReportsExport implements WithMultipleSheets
{
    use Exportable;

    private $transfers;

    /**
     * ReportsExport constructor.
     * @param Builder $transfers
     */
    public function __construct(Builder $transfers)
    {
        $this->transfers = $transfers;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        return [
            new TransferExport($this->transfers),
            new TotalOutstandingsExport($this->transfers)
        ];
    }
}