<?php

namespace Database\Factories;
use App\Models\Product;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockLog>
 */
class StockLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\StockLog::class;

    public function definition()
    {
        return [
            'product_id' => Product::factory(), // Creates related Product if none exists
            'type' => $this->faker->randomElement(['added', 'removed']),
            'quantity' => $this->faker->numberBetween(1, 20),
        ];
    }
}
