<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\PreviousCustDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

class PreviousCustDetailFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PreviousCustDetail::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'customer_id'=> Customer::factory()->create(),
            'house_no'=>$this->faker->randomNumber(2),
            'address1'=>$this->faker->address,
            'address2'=>$this->faker->address,
            'town'=>$this->faker->address,
            'county'=>$this->faker->country,
            'post_code'=>$this->faker->postcode,
            'home_no'=>$this->faker->randomNumber(3),
            'mobile_no'=>$this->faker->phoneNumber,
            'work_no'=>$this->faker->randomNumber(4),
            'email_address'=>$this->faker->email
        ];
    }
}
