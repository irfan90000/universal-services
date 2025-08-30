<?php

namespace App\Exports\Customer;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class CustomerDetailPdf implements FromView, ShouldQueue
{
    private $customer;

    /**
     * CustomerDetailPdf constructor.
     * @param $customer
     */
    public function __construct($customer)
    {
        $this->customer = $customer;
    }

    public function view(): view
    {
        return view('customer.detail', [
            'customer' => $this->customer
        ]);
    }

}
