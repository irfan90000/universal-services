<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Supplier::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'supplier_name'=>$this->faker->name,
            'address1'=>$this->faker->address,
            'address2'=>$this->faker->address,
            'town'=>$this->faker->address,
            'county'=>$this->faker->country,
            'post_code'=>$this->faker->postcode,
            'tel1'=>$this->faker->phoneNumber,
            'tel2'=>$this->faker->phoneNumber,
            'email'=>$this->faker->unique()->safeEmail,
            'rate'=>$this->faker->randomNumber(3),
            'type'=>$this->faker->text(6),
            'acc'=>$this->faker->text(5),
            'sort'=>$this->faker->text(5),
        ];
    }
}
