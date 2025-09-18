<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::inRandomOrder()->first()->id ?? Customer::factory(),
            'status'      => $this->faker->randomElement(['pending', 'paid', 'processing', 'completed']),
            'subtotal'    => 0, // will adjust later when items are attached
            'shipping'    => 0,
            'tax'         => 0,
            'total'       => 0,
        ];
    }
}
