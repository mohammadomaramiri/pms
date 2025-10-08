<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\EmployeeDetail;
use App\Models\User;

class EmployeeDetailFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = EmployeeDetail::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'salary' => fake()->randomFloat(2, 0, 9999999999.99),
            'nid' => fake()->word(),
            'phone' => fake()->phoneNumber(),
            'secondary_phone' => fake()->word(),
            'profile' => fake()->word(),
            'nid_file' => fake()->word(),
            'document' => '{}',
            'user_id' => User::factory(),
        ];
    }
}
