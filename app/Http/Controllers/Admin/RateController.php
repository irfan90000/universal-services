<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Rate;
use App\Models\Lookup;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Services\Traits\Sort;
use App\Services\Traits\Search;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Redirect;
use App\Exports\Supplier\SupplierRateExport;
use App\Exports\Supplier\CollectionStationExport;

class RateController extends Controller
{
    use Sort;
    use Search;

    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $rates = Rate::query();
        $rates = $this->search($rates, ['id', 'rate']);
        if ($request->has('query')) {
            $rates = $rates->orWhereHas('supplier', function (Builder $query) {
                $this->search($query, ['supplier_name']);
            });
            $rates = $rates->orWhereHas('countryData', function (Builder $query) {
                $this->search($query, ['value']);
            });
            $rates = $rates->orWhereHas('currencyData', function (Builder $query) {
                $this->search($query, ['slug']);
            });
        }
        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $rates = $this->sort($rates, $columns, $request->get('direction'));
        }

        $rates = $rates->with('supplier', 'countryData', 'currencyData')->orderBy('country', 'asc')->paginate(100);

        $params = $request->all();

        return Inertia::render('Rates/Index', [
            'rates' => $rates->withQueryString(),
            'params' => $params
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Inertia\Response
     */
    public function create()
    {
        $data['countries'] = Lookup::where('type', 'country')->get();
        $data['currencies'] = Lookup::where('type', 'currency')->get();
        $data['suppliers'] = Supplier::all();

        return Inertia::render('Rates/Create', [
            'data' => $data
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        $data = $this->validate($request, [
            'rate' => ['required', 'numeric'],
            'country' => ['required'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'currency' => ['required'],
        ]);

        $rate = Rate::create($data);
        if ($request->has('rateForm')) {
            return Redirect::route('rates.index')->with('success', 'Supplier rate created successfully');
        } else {
            return Redirect::route('suppliers.show', $rate->supplier_id)->with('success', 'Supplier rate created successfully');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {

        $rate = Rate::find($id);

        return response()->json(['rate' => $rate]);
    }
   public function rateEdit($id){

       $data['countries'] = Lookup::where('type', 'country')->get();
       $data['currencies'] = Lookup::where('type', 'currency')->get();
       $data['suppliers'] = Supplier::all();

       $rate = Rate::find($id);
       return Inertia::render('Rates/Create', [
           'rate' => $rate,
           'data'=>$data
       ]);
   }
    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Rate $rate)
    {
        $this->validate($request, [
            'rate' => ['required', 'numeric'],
            'country' => ['required', 'exists:lookups,slug'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'currency' => ['required', 'exists:lookups,slug'],

        ]);

        $rate->update($request->all());
        if ($request->has('rateForm')) {
            return Redirect::route('rates.index')->with('success', 'Supplier rate created successfully');
        } else {
            return Redirect::route('suppliers.show', $rate->supplier_id)->with('success', 'Supplier rate created successfully');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Rate $rate)
    {
        $rate->delete();

        return Redirect::route('suppliers.show', $rate->supplier_id)->with('success', 'Supplier rate deleted successfully.');
    }

    /**
     * @param Request $request
     * @return array
     */
    public function sortables(Request $request)
    {
        $sorts = [];
        foreach (['id', 'rate'] as $sort) {
            if ($request->get($sort)) {
                $sorts[] = $sort;
            }
        }

        return $sorts;
    }

    /**
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export($id)
    {
        return Excel::download(new SupplierRateExport($id), 'SuppliersRates.csv');
    }

    /**
     * @param $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportStation($id)
    {
        return Excel::download(new CollectionStationExport($id), 'CollectionStations.csv');
    }
}
