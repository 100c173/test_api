<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Restaurant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Italiano Ristorante',
                'location' => 'Rome, Italy',
                'description' => 'Authentic Italian cuisine with homemade pasta and wood-fired pizzas.',
                'products' => [
                    [
                        'name' => 'Margherita Pizza',
                        'description' => 'Classic pizza with tomato sauce, mozzarella, and fresh basil.',
                        'price' => 12.99,
                    ],
                    [
                        'name' => 'Fettuccine Alfredo',
                        'description' => 'Creamy pasta with parmesan cheese and butter sauce.',
                        'price' => 14.50,
                    ],
                    [
                        'name' => 'Tiramisu',
                        'description' => 'Traditional Italian dessert made with mascarpone and espresso.',
                        'price' => 7.00,
                    ],
                ],
            ],
            [
                'name' => 'Sushi Zen',
                'location' => 'Tokyo, Japan',
                'description' => 'Modern sushi bar offering traditional rolls and fusion dishes.',
                'products' => [
                    [
                        'name' => 'Salmon Nigiri',
                        'description' => 'Fresh salmon slice served on seasoned rice.',
                        'price' => 8.50,
                    ],
                    [
                        'name' => 'California Roll',
                        'description' => 'Crab, avocado, and cucumber wrapped in rice and seaweed.',
                        'price' => 9.00,
                    ],
                    [
                        'name' => 'Miso Soup',
                        'description' => 'Light soup made from fermented soybean paste and tofu.',
                        'price' => 4.00,
                    ],
                ],
            ],
            [
                'name' => 'Burger House',
                'location' => 'New York, USA',
                'description' => 'American-style burgers with gourmet toppings and crispy fries.',
                'products' => [
                    [
                        'name' => 'Classic Cheeseburger',
                        'description' => 'Juicy beef patty with cheddar cheese, lettuce, and tomato.',
                        'price' => 11.99,
                    ],
                    [
                        'name' => 'BBQ Bacon Burger',
                        'description' => 'Smoky BBQ sauce, crispy bacon, and caramelized onions.',
                        'price' => 13.49,
                    ],
                    [
                        'name' => 'French Fries',
                        'description' => 'Crispy golden fries with sea salt.',
                        'price' => 3.99,
                    ],
                ],
            ],
        ];

        foreach ($restaurants as $data) {
            $restaurant = Restaurant::create([
                'name' => $data['name'],
                'location' => $data['location'],
                'description' => $data['description'],
            ]);

            foreach ($data['products'] as $product) {
                Product::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                ]);
            }
        }
    }
}
