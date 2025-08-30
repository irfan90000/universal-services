<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Customer;
use App\Models\Lookup;
use App\Models\MoneyTransfer;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class BeneficiaryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return Inertia::render('Beneficiary/Create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'first_name' => ['required'],
        ]);

        $data = $request->all();
        if ($request->dob) {
            $data['dob'] = Carbon::parse($request->dob);
        }
        else{
            $data['dob'] = null;
        }

        $beneficiary = Beneficiary::create($data);

        return Redirect::route('transfers.create')->with('success', 'Beneficiary created successfully.')
            ->with('customer_id', $beneficiary->customer_id);

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Beneficiary $beneficiary)
    {

        $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
        $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
        $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
        $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
        $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
        $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
        $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
        $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();

        return Inertia::render('Beneficiary/Create', [
            'beneficiary' => $beneficiary,
            'customer' => $beneficiary->customer_id,
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Beneficiary $beneficiary)
    {

        $this->validate($request, [
            'first_name' => ['required'],
        ]);
        $data = $request->all();
        if ($request->dob) {
            $data['dob'] = Carbon::parse($request->dob);
        } else {
            $data['dob'] = null;
        }
        $beneficiary->update($data);
        return Redirect::route('transfers.create')->with('success', 'Beneficiary Updated successfully.')
            ->with('customer_id', $beneficiary->customer_id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function addBeneficiary($id)
    {

        $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
        $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
        $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
        $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
        $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
        $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
        $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
        $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();

        $customer = Customer::find($id);

        return Inertia::render('Beneficiary/Create', [
            'customer' => $customer,
            'data' => $data
        ]);
    }
}
