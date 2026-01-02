<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = Product::all();

        if ($products->count() === 0) {
            return;
        }

        for ($i = 1; $i <= 5; $i++) {
            $order = Order::create([
                'customer_name' => "Demo Customer {$i}",
                'customer_email' => "customer{$i}@example.com",
                'total' => 0,
                'status' => $i % 2 === 0 ? 'completed' : 'pending',
            ]);

            $lineItems = $products->random(min(3, $products->count()));
            $total = 0;

            foreach ($lineItems as $product) {
                $qty = rand(1, 3);
                $unitPrice = $product->price;
                $lineTotal = $qty * $unitPrice;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ]);

                $total += $lineTotal;
            }

            $order->update(['total' => $total]);
        }
    }
}
