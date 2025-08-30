<?php

namespace App\Http\Controllers\Admin;

use App\Models\MoneyTransfer;
use Inertia\Inertia;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\Traits\Sort;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Redirect;

class PaymentController extends Controller
{
    use Sort;
    use Filter;
    use Search;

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
            'tran_id' => ['required'],
            'amount' => ['required', 'numeric'],
            'type' => ['required', 'string'],
            'date_paid' => ['required', 'string']
        ]);

        $transferId = $request->get('tran_id');
        $request[strval($request->get('type'))] = $request->get('amount');
        $request['type'] = 'MONEY';
        $payment = Payment::orderBy('id', 'desc')->first();
        $id = $payment ? $payment->id + 1 : 1;
        $request['id'] = $id;
        $payment = Payment::create($request->all());
        $transfer = MoneyTransfer::find($transferId);
        $totalPaid = Payment::where('tran_id', $transferId)->sum('amount');
        $amount = $transfer->amount_sent + $transfer->inc_charge + ($transfer->nxt_day_charge ? $transfer->nxt_day_charge : 0);
        if (intval($totalPaid) >= intval($amount)) {
            $transfer->update(['status' => 'paid']);
        } elseif (intval($totalPaid) == 0) {
            $transfer->update(['status' => 'un_paid']);
        } else {
            $transfer->update(['status' => 'partially_paid']);
        }

        return redirect()->route('customers.show', $payment->customer_id)->with('success', 'Payment created successfully');
    }

    /**
     * @param Request $request
     * @param $id
     * @return \Inertia\Response
     */
    public function show(Request $request, $id)
    {
        $payments = Payment::query();
        $payments = $payments->where('customer_id', $id);
        $payments = $this->filterPayments($payments, ['cash_office', 'cash_bank', 'bank_transfer']);
        $payments = $this->search($payments, ['id', 'type', 'amount', 'date_paid', 'tran_id']);

        if ($request->has('direction')) {
            $columns = $this->sortPayments($request);
            $payments = $this->sort($payments, $columns, $request->get('direction'));
        } else {
            $payments = $payments->orderBy('id', 'asc');
        }

        return Inertia::render('Customers/Show', [
            'payments' => $payments->get(),
            'paymentParams' => $request->all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        $payment = Payment::where('id', $id)->first();

        return response()->json(['payment' => $payment]);
    }

    /**
     * @param Request $request
     * @param Payment $payment
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, Payment $payment)
    {


        $data = $this->validate($request, [
            'tran_id' => ['required'],
            'amount' => ['required', 'numeric'],
            'type' => ['required', 'string'],
            'date_paid' => ['required', 'string']
        ]);
        $data['cash_bank'] = null;
        $data['cash_office'] = null;
        $data['bank_transfer'] = null;
        $data['cheque'] = null;

        $data[strval($request->get('status'))] = $request->get('amount');
        $data['type'] = 'MONEY';
        $payment->update($data);

        $transfer = MoneyTransfer::find($request->get('tran_id'));
        $totalPaid = Payment::where('tran_id', $request->get('tran_id'))->sum('amount');
        $amount = $transfer->amount_sent + $transfer->inc_charge + ($transfer->nxt_day_charge ? $transfer->nxt_day_charge : 0);
        if (intval($totalPaid) >= intval($amount)) {
            $transfer->update(['status' => 'paid']);
        } elseif (intval($totalPaid) == 0) {
            $transfer->update(['status' => 'un_paid']);
        } else {
            $transfer->update(['status' => 'partially_paid']);
        }
        return Redirect::route('customers.show', $payment->customer_id)->with('success', 'Payment updated successfully.');
    }

    /**
     * @param Builder $query
     * @param $key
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
