<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Block;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\User;

class PaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'date' => fake()->date(),
            'status' => fake()->randomElement(["paid","unpaid"]),
            'type' => fake()->randomElement(["cash","bank","cheque"]),
            'document' => '{}',
            'amount' => fake()->randomFloat(2, 0, 9999999999.99),
            'block_id' => Block::factory(),
            'user_id' => User::factory(),
            'customer_id' => Customer::factory(),
        ];
    }
}
