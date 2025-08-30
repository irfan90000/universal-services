<?php

namespace Database\Factories;

use App\Models\Lookup;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LookupFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Lookup::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $word = $this->faker->word;
        return [
            'parent_type' => $this->faker->randomNumber(1),
            'type' => Str::slug($word),
            'value' => $word,
            'slug' => $word . '_type',
            'order' => $this->faker->numberBetween(1, 10),
            'enable' => $this->faker->boolean()
        ];
    }
}
