<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name'        => $this->faker->words(3, true),
            'description' => $this->faker->sentence(10),
            'price'       => $this->faker->numberBetween(1000, 50000), // adjust currency
            'quantity'    => $this->faker->numberBetween(10, 200),
        ];
    }
}
