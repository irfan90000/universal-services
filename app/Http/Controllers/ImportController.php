<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Imports\PinImport;
use App\Services\Supervisor;
use Illuminate\Http\Request;
use App\Imports\ChequeImport;
use App\Imports\PaymentImport;
use App\Imports\SupplierImport;
use App\Imports\CustomerImport;
use App\Imports\SupplierRateImport;
use App\Imports\MoneyTransferImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CollectionStationImport;
use App\Imports\PreviousCustDetailImport;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ImportController extends Controller
{
    public function index()
    {
        return Inertia::render('Import/Create');
    }

    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            [
                'file' => $request->file('file'),
                'extension' => strtolower($request->file('file')->getClientOriginalExtension()),
            ],
            [
                'file' => 'required',
                'extension' => 'required|in:csv',
            ]
        );

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $fileName = pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME);

        switch ($fileName) {
            case 'Suppliers':
                Excel::import(new SupplierImport(), $request->file('file'));
                break;
            case 'Customers':
                Excel::import(new CustomerImport(), $request->file('file'));
                break;
            case 'Payments':
                Excel::import(new PaymentImport(), $request->file('file'));
                break;
            case 'Pins':
                Excel::import(new PinImport(), $request->file('file'));
                break;
            case 'PreviousCustDetails':
                Excel::import(new PreviousCustDetailImport(), $request->file('file'));
                break;
            case 'Cheques':
                Excel::import(new ChequeImport(), $request->file('file'));
                break;
            case 'CollectionStations':
                Excel::import(new CollectionStationImport(), $request->file('file'));
                break;
            case 'MoneyTransfers':
                Excel::import(new MoneyTransferImport(), $request->file('file'));
                break;
            case 'SuppliersRates':
                Excel::import(new SupplierRateImport(), $request->file('file'));
        }
        $supervisord = new Supervisor();
//        if (!$supervisord->checkIfRunning()) {
//            $error = \Illuminate\Validation\ValidationException::withMessages([
//                'supervisor' => ['Queue works are not running, so data will not be imported. Please contact to administrator.']
//            ]);
//            throw $error;
//        }
    }
}
