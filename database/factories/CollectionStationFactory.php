<?php

namespace Database\Factories;

use App\Models\CollectionStation;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class CollectionStationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = CollectionStation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'supplier_id' => Supplier::factory()->create()->id,
            'station' => $this->faker->city,
            'name' => $this->faker->name,
            'address_line1' => $this->faker->address,
            'address_line2' => $this->faker->address,
            'address_line3' => $this->faker->address,
            'phone1' => $this->faker->phoneNumber,
            'phone2' => $this->faker->phoneNumber,
        ];
    }
}
