<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CollectionStation;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use App\Services\Traits\Sort;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use App\Models\Supplier;

class CollectionStationController extends Controller
{
    use Sort;
    use Filter;
    use Search;

    /**
     *
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $stations = CollectionStation::query();
        $stations = $this->search($stations, ['id', 'station', 'name', 'address_line1', 'address_line2', 'address_line3', 'phone1']);

        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $stations = $this->sort($stations, $columns, $request->get('direction'));
        } else {
            $stations = $stations->orderBy('id', 'asc');
        }
        $stations = $stations->with('supplier')->paginate(15);

        return Inertia::render('Stations/Index', [
            'stations' => $stations->withQueryString(),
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
        $suppliers = Supplier::all();
        return Inertia::render('Stations/Create', [
            'suppliers' => $suppliers
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validate($request,
            [
                'station' => ['required'],
                'name' => ['required', 'string'],
                'address_line1' => ['nullable', 'string'],
                'address_line2' => ['nullable', 'string'],
                'address_line3' => ['nullable', 'string'],
            ]);

        $data = $request->all();
        $station_id = CollectionStation::orderBy('id', 'desc')->first();
        $id = $station_id ? $station_id->id + 1 : 1;
        $data['id'] = $id;
        $station = new CollectionStation($data);
        $station->save();

        return Redirect::route('suppliers.show', $station->supplier_id);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Inertia\Response
     */
    public function show(Request $request, $id)
    {
        $stations = CollectionStation::query();
        $stations = $this->search($stations, ['id', 'name', 'station', 'phone1']);
        if ($request->has('query')) {
            $stations = $stations->orWhereHas('supplier', function (Builder $query) {
                $this->search($query, ['supplier_name']);
            });

        }
        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $stations = $this->sort($stations, $columns, $request->get('direction'));
        }

        $stations = $stations->with('supplier')->where('supplier_id', $id)->paginate(15);
        $paramss = $request->all();

        return Inertia::render('Suppliers/Show', [
            'stations' => $stations->withQueryString(),
            'paramss' => $paramss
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
        $station = CollectionStation::find($id);
        $suppliers = Supplier::all();
        return Inertia::render('Stations/Create', [
            'station' => $station,
            'suppliers' => $suppliers
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, CollectionStation $station)
    {
        $this->validate($request,
            [
                'supplier_id' => ['required', 'exists:suppliers,id'],
                'station' => ['required', 'string'],
                'name' => ['required', 'string'],
                'address_line1' => ['nullable', 'string'],
                'address_line2' => ['nullable', 'string'],
                'address_line3' => ['nullable', 'string'],
            ]);

        $station->update($request->all());

        return Redirect::route('suppliers.show', $station->supplier_id);
    }

    /**
     * @param CollectionStation $station
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(CollectionStation $station)
    {
        $station->delete();

        return Redirect::route('suppliers.show', $station->supplier_id)->with('success', 'Collection station deleted successfully.');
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
        if ($request->get('name') == 'true') {
            $sorts[] = 'name';

        }
        if ($request->get('station') == 'true') {
            $sorts[] = 'station';

        }

        if ($request->get('address_line1') == 'true') {
            $sorts[] = 'address_line1';
            $sorts[] = 'address_line2';
            $sorts[] = 'address_line2';
        }

        if ($request->get('phone1') == 'true') {
            $sorts[] = 'phone1';
        }
        return $sorts;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function collectionStation(Request $request)
    {
        $supplier = Supplier::where('supplier_name', $request->supplier_id)->first()->id;
        $stations = CollectionStation::where('supplier_id', $supplier)->orderby('station', 'asc')->get();
        return response()->json($stations, 200);

    }
}
