<?php

namespace Database\Seeders;

use App\Models\Interaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InteractionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        foreach ($users as $user) {
            foreach ($products->random(5) as $product) {
                Interaction::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'restaurant_id' => $product->restaurant_id,
                    'action' => 'order',
                    'value' => rand(1, 5), // rating
                ]);
            }
        }
    }
}
