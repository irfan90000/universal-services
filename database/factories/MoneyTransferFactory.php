<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\MoneyTransfer;
use Illuminate\Database\Eloquent\Factories\Factory;

class MoneyTransferFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = MoneyTransfer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [

            'customer_id' => Customer::factory()->create()->id,
            'amount_sent' => $this->faker->randomFloat(4),
            'inc_charge'=> $this->faker->randomFloat(3),
            'rate' => $this->faker->randomNumber(3),
            'type' => $this->faker->title,
            'title' => $this->faker->title,
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->lastName,
            'surname' => $this->faker->name,
            'relation' => $this->faker->text(8),
            'rel_title' => $this->faker->text(12),
            'rel_first_name' => $this->faker->firstName,
            'rel_middle_name' => $this->faker->lastName,
            'rel_surname' => $this->faker->name,
            'bank' => $this->faker->address,
            'branch' => $this->faker->title,
            'sort_code' => $this->faker->randomNumber(3),
            'account_no' => $this->faker->bankAccountNumber,
            'collection_station' => $this->faker->address,
            'receiver_tel' => $this->faker->phoneNumber,
            'amount_rs' => $this->faker->randomFloat(4),
            'reason' => $this->faker->title,
            'special_instructions' => $this->faker->text(15),
            'date' => $this->faker->dateTime,
            'cash_in_office' => $this->faker->randomFloat(3),
            'cash_in_bank' => $this->faker->randomFloat(4),
            'bank_tranfer'=>$this->faker->randomFloat(3),
            'cheque'=>$this->faker->randomFloat(3),
            'total_out_standing'=>$this->faker->randomFloat(),
            'regular'=>$this->faker->boolean,
            'nxt_day'=>$this->faker->boolean,
            'nxt_day_charge'=>$this->faker->randomFloat(4),
            'supplier'=>$this->faker->name,
            'method'=>$this->faker->text(8),
            'pins'=>$this->faker->text(8),
            'supplier_rate'=>$this->faker->randomFloat(4),
        ];
    }
}
