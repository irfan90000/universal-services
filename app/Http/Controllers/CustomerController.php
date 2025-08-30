<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use Carbon\Carbon;
use Inertia\Inertia;
use App\Models\Lookup;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Services\Traits\Sort;
use App\Models\MoneyTransfer;
use App\Services\Traits\Search;
use App\Services\Traits\Filter;
use App\Models\CollectionStation;
use Illuminate\Support\Facades\App;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Eloquent\Builder;
use App\Exports\Customer\CustomerDetailPdf;
use App\Exports\Payment\CustomerPaymentExport;
use App\Exports\Transfer\CustomerTransferExport;

class CustomerController extends Controller
{
    use Sort;
    use Filter;
    use Search;

    /**
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {

        $customers = Customer::query();
        $customers = $this->filter($customers, ['excellent' => 1, 'good' => 1, 'bad' => 1]);
        $customers = $this->search($customers, ['id', 'first_name', 'surname', 'middle_name', 'address1', 'address2', 'house_no', 'town', 'county', 'post_code', 'mobile_no', 'dob']);
        if ($request->has('query')) {
            $customers = $customers->orWhereHas('previousCustomer', function (Builder $query) {
                $this->search($query, ['address1', 'address2', 'house_no', 'town', 'county', 'post_code']);
            });
        }
        if ($request->has('direction')) {
            $columns = $this->sortables($request);

            $customers = $this->sort($customers, $columns, $request->get('direction'));
        } else {
            $customers = $customers->orderBy('first_name', 'asc')
                ->orderBy('surname', 'asc')->orderBy('dob', 'asc');
        }
        $customers = $customers->with('previousCustomer')->orderBy('first_name', 'asc')
            ->orderBy('surname', 'asc')->orderBy('dob', 'asc')->paginate(100);

        return Inertia::render('Customers/Index', [
            'customers' => $customers->withQueryString(),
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
        $titles = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();

        return Inertia::render('Customers/Create', [
            'titles' => $titles,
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
            'first_name' => ['required', 'string'],
            'surname' => ['required', 'string'],
            'dob' => ['required'],
            'mobile_no' => ['required', 'phone:Auto,GB'],
        ]);

        $data = $request->all();
        $customer_id = Customer::orderBy('id', 'desc')->first();
        $id = $customer_id ? $customer_id->id + 1 : 1;
        $data['id'] = $id;
        $data['dob'] = Carbon::parse($request->dob);
        if ($request->hasFile('license_upload')) {
            $licencePath = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->license_upload, 'public');
            $data['image_path1'] = $licencePath;
        }
        if ($request->hasFile('passport_upload')) {
            $passportPath = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->passport_upload, 'public');
            $data['image_path2'] = $passportPath;
        }
        if ($request->hasFile('idcard_upload')) {
            $passportPath = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->idcard_upload, 'public');
            $data['image_path3'] = $passportPath;
        }
        if ($request->hasFile('bill_upload')) {
            $billPath = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->bill_upload, 'public');
            $data['image_path4'] = $billPath;
        }

        $data['good'] = 0;
        $data['bad'] = 0;
        $data['excellent'] = 0;
        $data[$request->get('status')] = 1;
        $customer = new Customer($data);
        $customer->save();

        return Redirect::route('customers.show', $customer->id)->with('success', 'Customer created successfully.');
    }

    /**
     * @param Request $request
     * @param $id
     * @return \Inertia\Response
     */
    public function show(Request $request, $id)
    {
        $transfers = MoneyTransfer::query();
        $transfers = $transfers->where('customer_id', $id);
        $transfers = $this->filterTransaction($transfers, 'status', ['paid', 'un_paid', 'partially_paid']);
        if (!$request->has('payment_table')) {
            $transfers = $this->search($transfers, ['id', 'first_name', 'pins', 'surname', 'rel_first_name', 'rel_surname', 'type', 'date', 'amount_sent']);
        }

        if ($request->has('direction')) {
            $columns = $this->sortTransfer($request);
            $transfers = $this->sort($transfers, $columns, $request->get('direction'));
        } else {
            $transfers = $transfers->orderBy('id', 'desc');
        }
        $transfers = $transfers->with('previousCustomerDetail', 'customer', 'customerPins','beneficiary')->orderBy('id', 'desc')->paginate(15, '*', 'transfers_page');

        $customer = Customer::with('transactions', 'payments', 'cheques', 'previousCustomer', 'transactions.cheques', 'transactions.customerPins')->where('id', $id)->first();

        $totalAmountSent = 0.0;
        foreach ($customer->transactions as $transfer) {
            $totalAmountSent += $transfer->amount_sent + $transfer->inc_charge;
        }
        $customer['total_amount_sent'] = $totalAmountSent;
        $total_paid = $customer->payments()->sum('amount');

        $customer['total_paid'] = number_format($total_paid, $decimals = 2, ".", "");
        $customer['ballance'] = $customer['total_amount_sent'] - $customer['total_paid'];

        $payments = $this->payment($id);
        if ($request->has('payment_table')) {
            $payments = $this->paymentFilters($request, $id);
        }
        $payments = $payments->paginate(15, '*', 'payments_page');

        return Inertia::render('Customers/Show', [
            'customer' => $customer,
            'transfers' => $transfers->withQueryString(),
            'payments' => $payments->withQueryString(),
            'params' => $request->all()
        ]);

    }

    /**
     * @param $request
     * @param $customerId
     * @return CustomerController|Builder
     */
    public function paymentFilters($request, $customerId)
    {
        $payments = Payment::query();
        $payments = $payments->where('customer_id', $customerId);
        $payments = $this->filterPayments($payments, ['cash_office', 'cash_bank', 'bank_transfer']);
        $payments = $this->search($payments, ['id', 'type', 'amount', 'date_paid', 'tran_id']);
        if ($request->has('direction')) {
            $columns = $this->sortPayments($request);

            return $payments = $this->sort($payments, $columns, $request->get('direction'));

        } else {

            return $payments;
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return \Inertia\Response
     */
    public function transactionSearch(Request $request, $id)
    {
        $payments = Payment::query();
        $payments = $payments->where('customer_id', $id);
        $payments = $this->search($payments, ['id', 'type', 'amount', 'date_paid', 'tran_id', 'date', 'amount_sent']);
        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $payments = $this->sort($payments, $columns, $request->get('direction'));
        }
        $payments = $payments->with('customer')->paginate(300);
        $customer = Customer::with('transactions', 'payments', 'cheques', 'previousCustomer', 'transactions.cheques', 'transactions.customerPins')->where('id', $id)->first();
        $transaction = $customer->transactions ? $customer->transactions->sortByDesc('id')->first() : null;
        $customer['ballance'] = $transaction ? $transaction->total_out_standing : null;

        $transfers = MoneyTransfer::query();
        $transfers = $transfers->where('customer_id', $id);
        $transfers = $transfers->orderBy('id', 'asc');
        $transfers = $transfers->with('previousCustomerDetail', 'customer', 'customerPins')->paginate(300);

        return Inertia::render('Customers/Show', [
            'customer' => $customer,
            'transfers' => $transfers->withQueryString(),
            'payments' => $payments,
            'params' => [],
            'paymentParams' => $request->all()
        ]);

    }

    /**
     * @param $id
     * @return Builder
     */
    public function payment($id)
    {
        $payments = Payment::with('customer')->where('customer_id', $id)->orderBy('date_paid', 'desc');
        return $payments;
    }

    /**
     * @param Builder $query
     * @param $key
     * @param $filters
     * @return Builder
     */
    public function filterTransaction(Builder $query, $key, $filters)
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
     * @param Customer $customer
     * @return \Inertia\Response
     */
    public function edit(Customer $customer)
    {

        $titles = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();

        return Inertia::render('Customers/Edit', [
            'customer' => $customer,
            'titles' => $titles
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
            'first_name' => ['required', 'string'],
            'mobile_no' => ['nullable', 'phone:Auto,GB'],
        ]);

        $data = $request->all();
        $data['good'] = 0;
        $data['bad'] = 0;
        $data['excellent'] = 0;

        unset($data['_method']);
        unset($data['image_path1']);
        unset($data['image_path2']);
        unset($data['image_path3']);
        unset($data['image_path4']);

        $data[$request->get('status')] = 1;
        unset($data['status']);

        if ($request->file('file1')) {
            $file1Path = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->file('file1'), 'public');
            $data['image_path1'] = $file1Path;
        }
        if ($request->file('file2')) {
            $file2Path = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->file('file2'), 'public');
            $data['image_path2'] = $file2Path;
        }
        if ($request->file('file3')) {
            $file3Path = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->file('file3'), 'public');
            $data['image_path3'] = $file3Path;
        }
        if ($request->file('file4')) {
            $file4Path = Storage::disk('spaces')->put('customers/' . $id . ' - ' . $request->first_name . ' ' . $request->surname, $request->file('file4'), 'public');
            $data['image_path4'] = $file4Path;
        }
        unset($data['file1']);
        unset($data['file2']);
        unset($data['file3']);
        unset($data['file4']);
        if ($request->dob) {
            $data['dob'] = Carbon::parse($request->dob);
        } else {
            $data['dob'] = null;
        }
        $customer = Customer::where('id', $id)->first();
        $customer->update($data);

        return redirect()->route('customers.show', $customer->id)->with('customer', $customer)->with('success', 'Customer updated successfully.');
    }

    /**
     * @param Customer $customer
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return Redirect::route('customers.index')->with('success', 'Customer deleted successfully.');;
    }

    /**
     * @param Request $request
     * @return array
     */
    public function sortTransfer(Request $request)
    {
        $sorts = [];
        if ($request->get('id') == 'true') {
            $sorts[] = 'id';
        }
        if ($request->get('first_name') == 'true') {
            $sorts[] = 'first_name';
        }
        if ($request->get('amount_sent') == 'true') {
            $sorts[] = 'amount_sent';

        }
        if ($request->get('date') == 'true') {
            $sorts[] = 'date';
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
        if ($request->get('name') == 'true') {
            $sorts[] = 'first_name';
            $sorts[] = 'surname';
        }
        if ($request->get('address') == 'true') {
            $sorts[] = 'house_no';
            $sorts[] = 'address1';
        }
        if ($request->get('mobile') == 'true') {
            $sorts[] = 'mobile_no';
        }
        if ($request->get('date_of_birth') == 'true') {
            $sorts[] = 'dob';
        }

        return $sorts;
    }

    /**
     * @param $id
     * @return \Inertia\Response
     */
    public function addCustomerTransaction($id)
    {


        $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
        $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
        $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
        $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
        $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
        $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
        $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
        $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();

        $customerTransaction = Customer::find($id);

        return Inertia::render('Transfers/Create', [
            'customerTransaction' => $customerTransaction,
            'data' => $data
        ]);
    }

    public function Transaction($id)
    {
        $data['banks'] = Lookup::where('type', 'bank')->orderBy('value', 'asc')->get();
        $data['countries'] = Lookup::where('type', 'country')->orderBy('value', 'asc')->get();
        $data['reasons'] = Lookup::where('type', 'reason')->orderBy('value', 'asc')->get();
        $data['relations'] = Lookup::where('type', 'relation')->orderBy('value', 'asc')->get();
        $data['payment_types'] = Lookup::Where('type', 'payment_type')->orderBy('value', 'asc')->get();
        $data['suppliers'] = Supplier::where('type', 'Money')->orderBy('supplier_name', 'asc')->has('rates')->get();
        $data['types'] = Lookup::Where('type', 'collection_type')->orderBy('value', 'asc')->get();
        $data['titles'] = Lookup::where('type', 'title')->orderBy('value', 'asc')->get();


        $customerTransaction = Customer::find($id);


        return Inertia::render('Transfers/Create', [
            'customerTransaction' => $customerTransaction,
            'data' => $data,
        ]);
    }

    /**
     * @param Builder $query
     * @param $filters
     * @return Builder
     */
    public function filterPayments(Builder $query, $filters)
    {
        foreach ($filters as $filter) {
            if (request()->has($filter)) {
                $query->whereNotNull($filter);
            }
        }

        return $query;
    }

    /**
     * @param Request $request
     * @return array
     */
    public function sortPayments(Request $request)
    {
        $sorts = [];
        if ($request->has('id')) {
            $sorts[] = 'id';
        }
        if ($request->has('type')) {
            $sorts[] = 'type';
        }
        if ($request->has('amount')) {
            $sorts[] = 'amount';
        }
        if ($request->has('date_paid')) {
            $sorts[] = 'date_paid';
        }
        if ($request->has('tran_id')) {
            $sorts[] = 'tran_id';
        }

        return $sorts;
    }

    public function calBallance($transactions)
    {

    }

    /**
     * @param $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportCustomerTransfer($id)
    {
        return Excel::download(new CustomerTransferExport($id), 'MoneyTransfers.csv');
    }

    /**
     * @param $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportCustomerPayment($id)
    {
        return Excel::download(new CustomerPaymentExport($id), 'Payments.csv');
    }

    private function documentsExist($customer)
    {
        if ($customer->image_path1 != null || $customer->image_path2 != null || $customer->image_path3 != null || $customer->image_path4 != null) {
            return true;
        }
        return false;
    }

    private function addressExist($customer)
    {
        if ($customer->house_no != null || $customer->address1 != null || $customer->address2 != null || $customer->town != null || $customer->county != null || $customer->post_code != null) {
            return true;
        }
        return false;
    }
}
