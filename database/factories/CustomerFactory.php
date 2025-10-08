<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Customer;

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
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'password' => fake()->password(),
            'nid' => fake()->word(),
            'phone' => fake()->phoneNumber(),
            'secondary_phone' => fake()->word(),
            'profile' => fake()->word(),
            'nid_file' => fake()->word(),
            'document' => '{}',
        ];
    }
}
