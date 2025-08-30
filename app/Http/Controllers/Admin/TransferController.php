<?php

namespace App\Http\Controllers\Admin;

use App\Models\BeneficiaryAccount;
use App\Models\Pin;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\Rate;
use App\Models\Lookup;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\Customer;
use Barryvdh\DomPDF\PDF;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
use App\Models\MoneyTransfer;
use App\Services\Traits\Sort;
use App\Services\Traits\Search;
use App\Models\CollectionStation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use App\Notifications\TransactionInfo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Eloquent\Builder;

class TransferController extends Controller
{
    use Sort;
    use Search;

    /**
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
//        dd($request->all());
        $transfers = MoneyTransfer::query();
        $transfers = $this->filter($transfers, 'status', ['paid', 'un_paid', 'partially_paid']);
        $transfers = $this->search($transfers, ['id', 'first_name', 'surname', 'middle_name', 'rel_first_name', 'rel_surname', 'date', 'amount_sent']);

        if ($request->has('query')) {
            $transfers = $transfers->orWhereHas('customer', function (Builder $query) {
                $this->search($query, ['first_name', 'surname', 'date']);
            });
        }

        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $transfers = $this->sort($transfers, $columns, $request->get('direction'));
        } else {
            $transfers = $transfers->orderBy('id', 'desc');
        }

        $transfers = $transfers->with('previousCustomerDetail', 'customer', 'beneficiary')->paginate(100);
        return Inertia::render('Transfers/Index', [
            'transfers' => $transfers->withQueryString(),
            'params' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Inertia\Response
     */
    public function create(Request $request)
    {
        $value = session()->get('customer_id');
        $beneficiary_id = session()->get('beneficiary_id');
        if ($beneficiary_id) {
            $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
            $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
            $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
            $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
            $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
            $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
            $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
            $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();
            $transfer = MoneyTransfer::with('customer')->where('beneficiary_id', $beneficiary_id)->firstOrFail();
            $customerTransaction = Customer::find($value);
            return Inertia::render('Transfers/Create', [
                'data' => $data,
                'customerTransaction' => $customerTransaction,
                'transfer' => $transfer
            ]);
        }
        if (($value)) {
            $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
            $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
            $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
            $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
            $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
            $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
            $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
            $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();
            $customerTransaction = Customer::find($value);
            return Inertia::render('Transfers/Create', [
                'data' => $data,
                'customerTransaction' => $customerTransaction,
            ]);
        } else {
            $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
            $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
            $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
            $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
            $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
            $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
            $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
            $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();

            return Inertia::render('Transfers/Create', [
                'data' => $data,
            ]);
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'cust_first_name' => ['required', 'string'],
            'beneficiary_id' => ['required'],
            'type' => ['required'],
            'collection_station' => 'required_if:type,Cash',
            'bank' => 'required_if:type,Bank',
            'branch' => 'required_if:type,Bank',
            'account_no' => 'required_if:type,Bank',
            'same_day_charge' => ['required_if:same_day,true'],
            'amount_sent' => ['required', 'numeric'],
            'rate' => ['required', 'numeric'],
            'inc_charge' => ['required', 'numeric'],
            'amount_rs' => ['required', 'numeric'],
            'reason' => ['required'],
            'cash_in_office' => ['nullable', 'numeric'],
            'cash_in_bank' => ['nullable', 'numeric'],
            'bank_tranfer' => ['nullable', 'numeric'],
            'cheque' => ['nullable', 'numeric'],
        ]);

        DB::transaction(function () use ($request) {
            $transfer_id = MoneyTransfer::orderBy('id', 'desc')->first();
            $transfer = new MoneyTransfer($request->all());
            $transfer['id'] = $transfer_id ? $transfer_id->id + 1 : 1;
            $transfer['nxt_day'] = $request->has('same_day') ? $request->get('same_day') : null;
            $transfer['nxt_day_charge'] = $request->has('same_day_charge') ? $request->get('same_day_charge') : null;
            $transfer['inc_charge'] = $request->has('inc_charge') ? $request->get('inc_charge') : null;
            $transfer->cash_in_office = isset($request->cash_in_office) ? $request->cash_in_office : '0';
            $transfer->cash_in_bank = isset($request->cash_in_bank) ? $request->cash_in_bank : '0';
            $transfer->bank_tranfer = isset($request->bank_tranfer) ? $request->bank_tranfer : '0';
            $transfer->cheque = isset($request->cheque) ? $request->cheque : '0';
            if ($request->get('pins')) {
                $transfer_pin = $request->get('pins')[0]['pin'];

            }
            $transfer->pins = $transfer_pin ? $transfer_pin : '';
            $calculateStatus = $transfer->cash_in_office + $transfer->cash_in_bank + $transfer->bank_tranfer + $transfer->cheque;

            if ($calculateStatus >= $request->get('total')) {
                $transfer->status = 'paid';
            } elseif ($calculateStatus == 0) {
                $transfer->status = 'un_paid';
            } else {
                $transfer->status = 'partially_paid';
            }

            $transfer->cheque = isset($request->cheque) ? $request->cheque : '0';
            $transfer->date = now();
            $transfer->save();

            if ($request['type'] == 'BANK') {
                if ($request['account_no']) {
                    BeneficiaryAccount::updateOrCreate(
                        ['account_no' => $request['account_no'], 'beneficiary_id' => $request['beneficiary_id']],
                        [
                            'account_no' => $request['account_no'],
                            'beneficiary_id' => $request['beneficiary_id'],
                            'customer_id' => $transfer->customer_id,
                            'type' => $request['type'] ? $request['type'] : '',
                            'bank' => $request['bank'] ? $request['bank'] : '',
                            'branch' => $request['branch'] ? $request['branch'] : '',
                            'sort_code' => $request['sort_code'] ? $request['sort_code'] : '',
                            'collection_station' => $request['collection_station'] ? $request['collection_station'] : ''
                        ]);
                }
            }
            if ($request['type'] == 'CASH') {
                BeneficiaryAccount::updateOrCreate(
                    ['type' => $request['type'], 'beneficiary_id' => $request['beneficiary_id'], 'collection_station' => $request['collection_station']],
                    [
                        'beneficiary_id' => $request['beneficiary_id'],
                        'customer_id' => $transfer->customer_id,
                        'type' => $request['type'] ? $request['type'] : '',
                        'bank' => $request['bank'] ? $request['bank'] : '',
                        'branch' => $request['branch'] ? $request['branch'] : '',
                        'sort_code' => $request['sort_code'] ? $request['sort_code'] : '',
                        'collection_station' => $request['collection_station'] ? $request['collection_station'] : ''
                    ]);

            }
            $transfer->cash_in_office > 0 ? $this->addPayment($request, $transfer, 'cash_in_office') : null;
            $transfer->cash_in_bank > 0 ? $this->addPayment($request, $transfer, 'cash_in_bank') : null;
            $transfer->bank_tranfer > 0 ? $this->addPayment($request, $transfer, 'bank_transfer') : null;
            $transfer->cheque > 0 ? $this->addPayment($request, $transfer, 'cheque') : null;
//
//                if ($transfer->customer->email_address) {
//                $pdf = App::make('dompdf.wrapper');
//                $pdf->loadView('customer.transfer_pdf', [
//                    'transfer' => $transfer
//                ])->save("storage/pdf/{$transfer->customer->first_name}-{$transfer->id}.pdf");
//                $transfer->customer->notify(new TransactionInfo($transfer->id));
//            }
            $pins = $request->get('pins');
            foreach ($pins as $pin) {
                $pinTransfer = Pin::orderBy('id', 'desc')->first();
                $data['id'] = $pinTransfer ? $pinTransfer->id + 1 : 1;
                $data['pin'] = $pin['pin'];
                $data['tran_id'] = $transfer->id;
                $data['cust_id'] = $transfer->customer_id;
                Pin::create($data);
            }
        });

        return redirect()->route('transfers.index')->with('success', 'Transfer created successfully.');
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
     * @return \Inertia\Response
     */
    public function edit($id)
    {
        $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
        $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
        $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
        $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
        $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
        $data['stations'] = CollectionStation::orderBy('station', 'asc')->get();
        $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
        $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
        $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();
        $transfer = MoneyTransfer::with('customer')->where('id', $id)->firstOrFail();

        return Inertia::render('Transfers/Create', [
            'transfer' => $transfer,
            'data' => $data
        ]);
    }

    /**
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'customer_id' => ['required', 'numeric'],
//            'first_name' => ['required', 'string'],
            'beneficiary_id' => ['required'],
            'type' => ['required'],
            'collection_station' => 'required_if:type,Cash',
            'bank' => 'required_if:type,Bank',
            'branch' => 'required_if:type,Bank',
            'account_no' => 'required_if:type,Bank',
            'same_day_charge' => ['required_if:same_day,true'],
            'amount_sent' => ['required', 'numeric'],
            'rate' => ['required', 'numeric'],
            'inc_charge' => ['required', 'numeric'],
            'amount_rs' => ['required', 'numeric'],
            'reason' => ['required'],
            'cash_in_office' => ['nullable', 'numeric'],
            'cash_in_bank' => ['nullable', 'numeric'],
            'bank_tranfer' => ['nullable', 'numeric'],
            'cheque' => ['nullable', 'numeric'],
        ]);

        $transfer = MoneyTransfer::findOrFail($id);
        $data = $request->all();
        $data['customer_id'] = $request->get('customer_id');
        $data['nxt_day'] = $request->has('nxt_day') ? $request->get('nxt_day') : null;
        $data['same_day'] = $request->has('same_day') ? $request->get('same_day') : null;
        $data['nxt_day_charge'] = $request->has('same_day_charge') ? $request->get('same_day_charge') : null;
        $data['inc_charge'] = $request->has('inc_charge') ? $request->get('inc_charge') : null;

        $calculateStatus = $request->cash_in_office + $request->cash_in_bank + $request->bank_tranfer + $request->cheque;
        $total = $transfer->amount_sent + $data['nxt_day_charge'] + $data['inc_charge'];

        if ($calculateStatus >= $total) {
            $data['status'] = 'paid';
        } elseif ($calculateStatus == 0) {
            $data['status'] = 'un_paid';
        } else {
            $data['status'] = 'partially_paid';
        }
        unset($data['pins']);
        $transfer->update($data);
        $transfer->payments()->delete();
        $transfer->cash_in_office > 0 ? $this->addPayment($request, $transfer, 'cash_in_office') : null;
        $transfer->cash_in_bank > 0 ? $this->addPayment($request, $transfer, 'cash_in_bank') : null;
        $transfer->bank_tranfer > 0 ? $this->addPayment($request, $transfer, 'bank_transfer') : null;
        $transfer->cheque > 0 ? $this->addPayment($request, $transfer, 'cheque') : null;
        $pins = $request->get('pins');
        $pinIds = collect($pins)->pluck('id')->reject(function ($item) {
            return $item == null;
        })->toArray();
        $transfer->customerPins()->whereNotIn('id', $pinIds)->delete();
        foreach ($pins as $pin) {
            $pin['id'] = $pin['id'] ?? (Pin::orderBy('id', 'desc')->first() ? Pin::orderBy('id', 'desc')->first()->id + 1 : 1);
            Pin::updateOrCreate(['id' => $pin['id']], $pin);
        }
        return redirect()->route('transfers.index')->with('success', 'Transfer updated successfully.');
    }

    /**
     * @param MoneyTransfer $transfer
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(MoneyTransfer $transfer)
    {

        $transfer->delete();
        Payment::where('tran_id', $transfer->id)->delete();

        return Redirect::route('transfers.index')->with('success', 'Transfer deleted successfully.');
    }

    /**]
     * @param Request $request
     * @return array
     */
    public function sortables(Request $request)
    {
        $sorts = [];
        if ($request->get('id') == 'true') {
            $sorts[] = 'id';
        }
        if ($request->get('rel_first_name') == 'true') {
            $sorts[] = 'rel_first_name';
        }
        if ($request->get('date') == 'true') {
            $sorts[] = 'date';
        }
        if ($request->get('amount_sent') == 'true') {
            $sorts[] = 'amount_sent';
        }

        return $sorts;
    }

    /**
     * @param Builder $query
     * @param $key
     * @param array $filters
     * @return Builder
     */
    public function filter(Builder $query, $key, $filters)
    {
        $query->where(function ($query) use ($filters, $key) {
            foreach ($filters as $filter) {
                if (request()->has($filter)) {
                    $query->orWhere($key, $filter);
                }
            }
        });

        return $query;
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchCustomer()
    {
        $customers = Customer::query();
        $customers = $this->customerSearch($customers, ['title', 'id', 'middle_name', 'first_name', 'surname', 'address1', 'address2', 'house_no', 'town', 'county', 'post_code', 'mobile_no', 'dob']);
        $customers = $customers->orderBy('id', 'asc')->get();

        return response()->json($customers, 200);
    }

    /**
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateCustomer($id)
    {
        MoneyTransfer::where('id', $id)->update(['customer_id' => \request('customer_id')]);

        return response()->json('success', 200);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchSupplier(Request $request)
    {
        $supplier = Supplier::where('supplier_name', $request->supplier_name)->first()->id;
        $supplierCountry = Rate::with('countryData')->where('supplier_id', $supplier)->orderBy('country', 'asc')->get();

        return response()->json($supplierCountry, 200);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchRate(Request $request)
    {
        $supplier = Supplier::where('supplier_name', $request->supplier_name)->first()->id;
        $supplierRate = Rate::where('supplier_id', $supplier)->where('country', $request->dst_country)->first()->rate;

        return response()->json($supplierRate, 200);
    }

    /**
     * @param $request
     * @param $transfer
     * @param $type
     */
    public function addPayment($request, $transfer, $type)
    {
        $payment_id = Payment::orderBy('id', 'desc')->first();
        $payment = new Payment();
        $payment['id'] = $payment_id ? $payment_id->id + 1 : 1;
        $payment->customer_id = $transfer->customer_id;
        if ($type == 'cash_in_office') {
            $payment->cash_office = ($transfer->cash_in_office > 0 ? $transfer->cash_in_office : null);
            $payment->amount = $transfer->cash_in_office;
        } elseif ($type == 'cash_in_bank') {
            $payment->cash_bank = ($transfer->cash_in_bank > 0 ? $transfer->cash_in_bank : null);
            $payment->amount = $transfer->cash_in_bank;
        } elseif ($type == 'bank_transfer') {
            $payment->bank_transfer = ($transfer->bank_tranfer > 0 ? $transfer->bank_tranfer : null);
            $payment->amount = $transfer->bank_tranfer;
        } elseif ($type == 'cheque') {
            $payment->cheque = ($transfer->cheque > 0 ? $transfer->cheque : null);
            $payment->amount = $transfer->cheque;
        }
        $payment->date_paid = $transfer->created_at;
        $payment->type = 'MONEY';
        $payment->paid_by = $request->cust_first_name . " " . $request->cust_surname;
        $payment->received_by = $transfer->first_name . " " . $request->surname;
        $payment->tran_id = $transfer->id;
        $payment->save();
    }

    public function searchReceiver(Request $request)
    {
        $baneficiaries = Beneficiary::where('customer_id', $request->selected_customer)->get();

        return response()->json($baneficiaries, 200);
    }

    public function searchBeneficiaryAccount(Request $request)
    {

        $baneficiary = BeneficiaryAccount::where('id', $request->selected_account)->first();

        return response()->json($baneficiary, 200);
    }

    public function searchBank(Request $request)
    {
        if ($request->type == 'BANK') {

            $beneficiaryAccounts = BeneficiaryAccount::where('type', 'BANK')->where('beneficiary_id', $request->beneficiary_id)->orderBy('id', 'desc')->get();

            return response()->json($beneficiaryAccounts, 200);
        } else {

            $beneficiaryAccounts = BeneficiaryAccount::where('type', 'CASH')->where('beneficiary_id', $request->beneficiary_id)->orderBy('id', 'desc')->get();

            return response()->json($beneficiaryAccounts, 200);
        }


    }
}
