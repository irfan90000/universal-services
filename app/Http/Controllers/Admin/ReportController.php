<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;

use Inertia\Inertia;
use App\Models\Supplier;
use Maatwebsite\Excel\Excel;
use Illuminate\Http\Request;
use App\Models\MoneyTransfer;
use App\Services\Traits\Search;
use App\Models\CollectionStation;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use App\Exports\Reports\TransferExport;
use Illuminate\Database\Eloquent\Builder;

class ReportController extends Controller
{
    use Search;

    /**
     * @param Request $request
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $suppliers = Supplier::all();
        $collectionStations = CollectionStation::all();
        $transfers = MoneyTransfer::query();
        $data = $request->all();

        unset($data['page']);
        unset($data['query']);
        unset($data['type']);

        if ($request->has('query')) {
            $transfers = $transfers->where(function ($transfers) {
                $transfers = $this->search($transfers, ['first_name', 'surname', 'rel_first_name', 'rel_surname']);
                $transfers->orWhereHas('customer', function (Builder $query) {
                    $this->search($query, ['first_name', 'surname']);
                });
            });
        }
        
        $transfers = $this->filter($transfers, $data);
        $transfers = $request->get('type') == 'money_outstanding' ? $transfers = $this->filterMoneyOutstandings($transfers) : $transfers;

        return Inertia::render('Reports/MoneyTransfer', [
            'transfers' => $transfers->with('customer', 'stationData', 'customerPins')->paginate(100)->withQueryString(),
            'params' => $request->all(),
            'suppliers' => $suppliers,
            'collection_stations' => $collectionStations,
        ]);
    }

    /**
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export(Request $request)
    {
        $transfers = $this->exportFilter($request);

        return (new TransferExport($transfers->with('customer')))->download($request->get('date_from') . '  -  ' . $request->get('date_to') . '.xlsx');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportPdf(Request $request)
    {
        $transfers = $this->exportFilter($request);
        $totalAmountSent = $transfers->sum('amount_sent');
        $totalAmountRs = $transfers->sum('amount_rs');
        $pdf = App::make('dompdf.wrapper');
        $pdf->setPaper('A4', 'landscape');

        $date_from = str_replace("-", "",  $request->get('date_from'));
        $date_to = str_replace("-", "", $request->get('date_to'));

        if ($date_from == $date_to) {
            return $pdf->loadView('reports.money-transfer', [
                'transfers' => $transfers->get(),
                'total_amount_sent' => $totalAmountSent,
                'total_amount_rs' => $totalAmountRs
            ])->download($date_from . '.pdf', Excel::DOMPDF);
        } else {
            return $pdf->loadView('reports.money-transfer', [
                'transfers' => $transfers->get(),
                'total_amount_sent' => $totalAmountSent,
                'total_amount_rs' => $totalAmountRs
            ])->download($date_from . '-' . $date_to . '.pdf', Excel::DOMPDF);
        }
    }

    /**
     * @param Builder $query
     * @param array $filters
     * @return Builder
     */
    public function filter(Builder $query, array $filters)
    {
        if ($filters) {
            $query->where(function ($query) use ($filters) {
                foreach ($filters as $key => $value) {
                    if ($key == 'date_from') {
                        $query->whereBetween('date', [Carbon::parse($value)->startOfDay(), Carbon::parse($filters['date_to'])->endOfDay()]);
                    } elseif ($key != 'date_to') {
                        $query->where($key, $value);
                    }
                }
            });
            return $query;
        } else {
            $query->where(function ($query) use ($filters) {
                $query->whereBetween('date', [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()]);
            });
            return $query;
        }


    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function filterMoneyOutstandings(Builder $query)
    {
        $transfers = $query->where('total_out_standing', '!=', null)->where('total_out_standing', '>', 0);

        return $transfers;
    }

    /**
     * @param Request $request
     * @return Builder
     */
    public function exportFilter(Request $request)
    {
        $data = $request->all();

        unset($data['query']);
        unset($data['page']);
        unset($data['type']);
        if ($data['collection_station'] == 'all') {
            unset($data['collection_station']);
        }
        if ($data['supplier'] == 'all') {
            unset($data['supplier']);
        }

        $transfers = MoneyTransfer::query();
        if ($request->has('query')) {
            $transfers = $transfers->where(function ($transfers) {
                $transfers = $this->search($transfers, ['first_name', 'surname', 'rel_first_name', 'rel_surname']);
                $transfers->orWhereHas('customer', function (Builder $query) {
                    $this->search($query, ['first_name', 'surname']);
                });
            });
        }
        $transfers = $this->filter($transfers, $data);
        $transfers = $request->get('type') == 'money_outstanding' ? $transfers = $this->filterMoneyOutstandings($transfers) : $transfers;

        return $transfers;
    }
}
