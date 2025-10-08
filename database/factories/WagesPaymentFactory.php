<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\WagesPayment;

class WagesPaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = WagesPayment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'month' => fake()->date(),
            'status' => fake()->randomElement(["paid","unpaid"]),
            'type' => fake()->randomElement(["cash","bank","cheque"]),
            'document' => '{}',
            'amount' => fake()->randomFloat(2, 0, 9999999999.99),
            'user_id' => User::factory(),
        ];
    }
}
