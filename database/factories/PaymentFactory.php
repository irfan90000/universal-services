<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\MoneyTransfer;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'customer_id'=> Customer::factory()->create(),
            'amount'=>$this->faker->randomFloat(5),
            'cash_office'=>$this->faker->randomFloat(5),
            'cash_bank'=>$this->faker->randomFloat(5),
            'bank_transfer'=>$this->faker->randomFloat(5),
            'cheque'=>$this->faker->randomFloat(5),
            'type'=>$this->faker->title,
            'date_paid'=>$this->faker->dateTime,
            'paid_by'=>$this->faker->name,
            'received_by'=>$this->faker->name,
            'tran_id'=> MoneyTransfer::factory()->create()
        ];
    }
}
