<?php

namespace Database\Factories;

use App\Models\Cheque;
use App\Models\Customer;
use App\Models\MoneyTransfer;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChequeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Cheque::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'cust_id' => Customer::factory()->create(),
            'tran_id' => MoneyTransfer::factory()->create(),
            'amount' => $this->faker->randomFloat(5),
            'bank_name' => $this->faker->title,
            'cheque_no' => $this->faker->randomNumber(6),
            'chq_date' => $this->faker->dateTime,
        ];
    }
}
