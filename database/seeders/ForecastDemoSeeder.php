<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ForecastDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * This creates two products (Tomato, Potato) for the first user and
     * creates sample orders across years so the forecasting endpoint can
     * return real, DB-driven historical data during development.
     *
     * Note: Safe for development only. Don't run this on production.
     */
    public function run()
    {
        $user = User::first();
        if (! $user) {
            $this->command->info('No users found in DB. Create a user first.');
            return;
        }

        $this->command->info('Seeding demo products and orders for user: ' . $user->email);

        $products = [
            [
                'name' => 'Tomato',
                'category' => 'Vegetables',
                'description' => 'Demo Tomato product',
                'price_per_unit' => 10.00,
                'stock_quantity' => 1000,
                'unit' => 'kg',
                'location' => 'Demo Farm',
                'is_available' => true,
            ],
            [
                'name' => 'Potato',
                'category' => 'Tubers',
                'description' => 'Demo Potato product',
                'price_per_unit' => 8.00,
                'stock_quantity' => 1000,
                'unit' => 'kg',
                'location' => 'Demo Farm',
                'is_available' => true,
            ],
        ];

        foreach ($products as $p) {
            $product = Product::firstOrCreate([
                'user_id' => $user->id,
                'name' => $p['name'],
            ], array_merge($p));

            // create sample orders over the last 3 years
            $years = [2022, 2023, 2024];
            foreach ($years as $year) {
                // create a couple of orders in different months
                for ($m = 3; $m <= 9; $m += 3) {
                    $qty = rand(50, 200);
                    Order::create([
                        'buyer_id' => $user->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'original_price_per_unit' => $product->price_per_unit ?? 0,
                        'negotiated_price_per_unit' => null,
                        'total_amount' => ($product->price_per_unit ?? 0) * $qty,
                        'status' => 'delivered',
                        'created_at' => Carbon::create($year, $m, rand(1, 20)),
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }
        }

        $this->command->info('Forecast demo seeder complete.');
    }
}
