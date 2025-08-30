<?php

namespace App\Http\Controllers\Admin;

use App\Models\Rate;
use App\Services\Currencies;
use Inertia\Inertia;
use App\Models\Lookup;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Services\Traits\Sort;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use App\Models\CollectionStation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Eloquent\Builder;


class SupplierController extends Controller
{
    use Sort;
    use Filter;
    use Search;

    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $suppliers = Supplier::query();
        $suppliers = $this->search($suppliers, ['id', 'supplier_name', 'address1', 'address2', 'town', 'county', 'type', 'postcode', 'tel1']);

        if ($request->has('direction')) {
            $columns = $this->sortablesSupplier($request);
            $suppliers = $this->sort($suppliers, $columns, $request->get('direction'));
        } else {
            $suppliers = $suppliers->orderBy('supplier_name', 'asc');
        }
        $suppliers = $suppliers->orderBy('supplier_name', 'asc')->paginate(100);

        return Inertia::render('Suppliers/Index', [
            'suppliers' => $suppliers->withQueryString(),
            'params' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Inertia\Response
     */
    public function create()
    {
        $supplierTpyes = Lookup::where('type', 'supplier_type')->where('enable', 1)->get();
        return Inertia::render('Suppliers/Create', [
            'supplierTpyes' => $supplierTpyes
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'supplier_name' => ['required'],
            'address1' => ['nullable'],
            'address2' => ['nullable'],
            'town' => ['nullable'],
            'county' => ['nullable'],
            'postcode' => ['nullable', 'string'],
            'tel1' => ['nullable', 'phone:Auto,GB'],
            'tel2' => ['nullable', 'phone:Auto,GB'],
            'email' => ['nullable', 'unique:suppliers,email'],
            'type' => ['nullable', 'string'],
            'acc' => ['nullable'],
            'sort' => ['nullable', 'integer'],
        ]);
        $data = $request->all();
        $supplier_id = Supplier::orderBy('id', 'desc')->first();
        $id = $supplier_id ? $supplier_id->id + 1 : 1;
        $data['id'] = $id;
        $supplier = new Supplier($data);
        $supplier->save();

        return Redirect::route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    /**
     * Display the specified resource.
     * @param int $id
     * @return \Inertia\Response
     */
    public function show(Request $request, $id)
    {
        $countries = Lookup::where('type', 'country')->get();
        $currencies = (new Currencies())->all();

        if ($request->has('station_request')) {
            return $this->collectionSearch($request, $id);
        } else {

            $rates = Rate::query();
            $rates = $rates->where('supplier_id', $id);

            $rates = $rates->Where(function ($q) use ($rates) {
                $q = $this->search($q, ['id', 'rate']);
                return $q->orWhereHas('countryData', function (Builder $query) {
                    return $this->search($query, ['value']);
                })->orWhereHas('currencyData', function (Builder $query) {
                    return $this->search($query, ['slug']);
                });
            });

            if ($request->has('direction')) {

                $columns = $this->sortables($request);
                $rates = $this->sort($rates, $columns, $request->get('direction'));
            }
            $stations = CollectionStation::where('supplier_id', $id)->orderBy('station', 'asc')->get();
            $rates = $rates->with('countryData', 'currencyData')->orderBy('country', 'asc')->get();

            $params = $request->all();
            $supplier = Supplier::with('rates')->where('id', $id)->first();
            return Inertia::render('Suppliers/Show', [
                'supplier' => $supplier,
                'stations' => $stations,
                'rates' => $rates,
                'params' => $params,
                'countries' => $countries,
                'currencies' => $currencies
            ]);
        }
    }

    /**
     * @param $request
     * @param $id
     * @return \Inertia\Response
     */
    public function collectionSearch($request, $id)
    {
        $countries = Lookup::where('type', 'country')->get();
        $currencies = (new Currencies())->all();
        $stations = CollectionStation::query();
        $stations = $stations->where('supplier_id', $id);
        $stations = $this->search($stations, ['id', 'name', 'station', 'phone1']);
        if ($request->has('query')) {
            $stations = $stations->orWhereHas('supplier', function (Builder $query) {
                $this->search($query, ['supplier_name']);
            });

        }
        if ($request->has('direction')) {
            $columns = $this->stationSortables($request);
            $stations = $this->sort($stations, $columns, $request->get('direction'));
        }

        $stations = $stations->with('supplier')->where('supplier_id', $id)->orderBy('station', 'asc')->paginate(100);
        $supplier = Supplier::with('rates')->where('id', $id)->first();
        $paramss = $request->all();
        $rates = Rate::with('countryData', 'currencyData')->where('supplier_id', $id)->orderBy('country', 'asc')->get();

        return Inertia::render('Suppliers/Show', [
            'stationsSearch' => $stations->withQueryString(),
            'paramss' => $paramss,
            'rates' => $rates,
            'countries' => $countries,
            'currencies' => $currencies,
            'supplier' => $supplier,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Inertia\Response
     */
    public function edit($id)
    {
        $supplier = Supplier::find($id);
        $supplierTpyes = Lookup::where('type', 'supplier_type')->where('enable', 1)->get();

        return Inertia::render('Suppliers/Create', [
            'supplier' => $supplier,
            'supplierTpyes' => $supplierTpyes

        ]);
    }

    /**
     * @param Request $request
     * @param Supplier $supplier
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, Supplier $supplier)
    {
        $this->validate($request, [
            'supplier_name' => ['required'],
            'address1' => ['nullable'],
            'address2' => ['nullable'],
            'town' => ['nullable'],
            'county' => ['nullable'],
            'postcode' => ['nullable', 'string'],
            'email' => ['nullable', 'unique:suppliers,email,' . $supplier->email . ',email'],
            'type' => ['nullable', 'string'],
            'acc' => ['nullable'],
            'sort' => ['nullable', 'integer'],
        ]);
        $supplier->update($request->all());

        return Redirect::route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    /**
     * @param Supplier $supplier
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return Redirect::route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }

    /**
     * @param Request $request
     * @return array
     */
    public function stationSortables(Request $request)
    {
        $sorts = [];
        if ($request->get('id') == 'true') {
            $sorts[] = 'id';
        }
        if ($request->get('name') == 'true') {
            $sorts[] = 'name';
        }
        if ($request->get('station') == 'true') {
            $sorts[] = 'station';
        }
        if ($request->get('phone1') == 'true') {
            $sorts[] = 'phone1';
        }

        return $sorts;
    }

    /**
     * @param Request $request
     * @return array
     */
    public function sortables(Request $request)
    {
        $sorts = [];
        if ($request->get('id') == 'true') {
            $sorts[] = 'id';
        }
        if ($request->get('rate') == 'true') {
            $sorts[] = 'rate';
        }
        if ($request->get('country') == 'true') {
            $sorts[] = 'country';
        }
        if ($request->get('currency') == 'true') {
            $sorts[] = 'currency';
        }

        return $sorts;
    }

    /**
     * @param Request $request
     * @return array
     */
    public function sortablesSupplier(Request $request)
    {
        $sorts = [];
        if ($request->get('id') == 'true') {
            $sorts[] = 'id';
        }
        if ($request->get('address1') == 'true') {
            $sorts[] = 'address1';
            $sorts[] = 'address2';
            $sorts[] = 'town';
            $sorts[] = 'county';
        }
        if ($request->get('supplier_name') == 'true') {
            $sorts[] = 'supplier_name';
        }
        if ($request->get('tel1') == 'true') {
            $sorts[] = 'tel1';
        }
        if ($request->get('type') == 'true') {
            $sorts[] = 'type';
        }

        return $sorts;
    }
}
