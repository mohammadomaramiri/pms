<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Block;
use App\Models\Building;
use App\Models\Customer;

class BlockFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Block::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'status' => fake()->boolean(),
            'property_type' => fake()->randomElement(["apartment","shop","basement","rooftop"]),
            'deal_type' => fake()->randomElement(["rental","sale","mortgage"]),
            'unique_id' => fake()->word(),
            'floor' => fake()->word(),
            'owner_name' => fake()->word(),
            'price' => fake()->randomFloat(2, 0, 9999999999.99),
            'rent' => fake()->randomFloat(2, 0, 9999999999.99),
            'rooms' => fake()->numberBetween(-10000, 10000),
            'area' => fake()->randomFloat(2, 0, 99999999.99),
            'description' => fake()->text(),
            'building_id' => Building::factory(),
            'customer_id' => Customer::factory(),
        ];
    }
}
