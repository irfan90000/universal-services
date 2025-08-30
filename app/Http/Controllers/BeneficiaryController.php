<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Inertia\Inertia;
use App\Models\Lookup;
use App\Models\Customer;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class BeneficiaryController extends Controller
{



    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index()
    {
        $beneficiaries = Beneficiary::all();
        return Inertia::render('Beneficiary/Index', [
            'beneficiaries' => $beneficiaries
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {

        $this->validate($request, [
            'first_name' => ['required'],
            'middle_name' => ['required'],
            'last_name' => ['required'],
            'surname' => ['required'],
            'country' => ['required'],
            'city' => ['required'],
            'state' => ['required'],
            'phone' => ['required', 'phone:Auto,GB'],
            'email' => ['required', 'unique:beneficiaries', 'email'],
        ]);



//        $beneficiary = Beneficiary::create($request->all());
//        dd('hello');
//
//        $customerTransaction = Customer::where('customer_id', $beneficiary->receiver_customer_id)->first();
//        $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
//        $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
//        $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
//        $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
//        $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
//        $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
//        $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
//        $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();
//
////        return Inertia::render('Transfers/Create', [
////            'data' => $data,
////            'customerTransaction' => $customerTransaction
////        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Inertia\Response
     */
    public function show($id)
    {

        $customer = Customer::find($id);
        $data['countries'] = Lookup::where('type', 'country')->get();

        return Inertia::render('Beneficiary/Create', [
            'customer' => $customer,
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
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
}
