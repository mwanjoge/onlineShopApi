<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        Product::factory()->count(50)->create();
        Customer::factory()->count(50)->create();

        $customers = Customer::all();
        $products  = Product::all();

        // ensure we have enough data
        if ($customers->count() === 0 || $products->count() === 0) {
            $this->command->warn('No customers or products found. Run CustomerSeeder and ProductSeeder first.');
            return;
        }

        Order::factory()->count(50)->create()->each(function ($order) use ($products) {
            $itemsCount = rand(1, 5);
            $subtotal   = 0;

            for ($i = 0; $i < $itemsCount; $i++) {
                $product = $products->random();
                $qty     = rand(1, 3);
                $lineTotal = $product->price * $qty;

                $order->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $product->price,
                    'quantity'     => $qty,
                    'line_total'   => $lineTotal,
                ]);

                $subtotal += $lineTotal;
            }

            $order->update([
                'subtotal' => $subtotal,
                'total'    => $subtotal, // ignoring tax/shipping for simplicity
            ]);

            // If status is "paid", record a payment
            if ($order->status === 'paid' || $order->status === 'completed') {
                $order->payments()->create([
                    'provider' => 'manual',
                    'status'   => 'success',
                    'amount'   => $order->total,
                    'payload'  => ['note' => 'Seeder payment'],
                ]);
            }
        });

    }
}
