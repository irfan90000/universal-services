<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'title'=>$this->faker->title,
            'first_name'=>$this->faker->firstName,
            'middle_name'=>$this->faker->lastName,
            'surname'=>$this->faker->name,
            'house_no'=>$this->faker->randomNumber(2),
            'address1'=>$this->faker->address,
            'address2'=>$this->faker->address,
            'town'=>$this->faker->address,
            'county'=>$this->faker->country,
            'post_code'=>$this->faker->postcode,
            'home_no'=> $this->faker->randomNumber(2),
            'mobile_no' =>$this->faker->phoneNumber,
            'work_no'=>$this->faker->randomNumber(2),
            'email_address'=>$this->faker->unique()->safeEmail,
            'license'=>$this->faker->randomNumber(2),
            'passport'=>$this->faker->randomNumber(2),
            'id_card'=>$this->faker->boolean,
            'bill'=>$this->faker->boolean,
            'excellent'=>$this->faker->boolean,
            'good'=>$this->faker->boolean,
            'bad'=>$this->faker->boolean,
            'image_path1'=>$this->faker->imageUrl(),
            'image_path2'=>$this->faker->imageUrl(),
            'image_path3'=>$this->faker->imageUrl(),
            'image_path4'=>$this->faker->imageUrl(),
            'dob'=>$this->faker->dateTime,
            'notes'=>$this->faker->text(10)
        ];
    }
}
