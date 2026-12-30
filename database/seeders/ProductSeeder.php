<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ],
        );

        $categories = Category::query()
            ->where('created_by', $user->id)
            ->pluck('id', 'slug');

        $products = [
            [
                'category_id' => $categories['electronics'],
                'name' => 'Wireless Mouse',
                'price' => 2500,
                'stock' => 50,
                'description' => 'Ergonomic wireless mouse with USB receiver.',
            ],
            [
                'category_id' => $categories['electronics'],
                'name' => 'Mechanical Keyboard',
                'price' => 7500,
                'stock' => 30,
                'description' => 'Compact mechanical keyboard with tactile switches.',
            ],
            [
                'category_id' => $categories['electronics'],
                'name' => 'USB-C Hub',
                'price' => 3500,
                'stock' => 40,
                'description' => '7-in-1 USB-C hub with HDMI and SD card reader.',
            ],
            [
                'category_id' => $categories['electronics'],
                'name' => 'Noise-Canceling Headphones',
                'price' => 15000,
                'stock' => 20,
                'description' => 'Over-ear Bluetooth headphones with active noise cancellation.',
            ],
            [
                'category_id' => $categories['books'],
                'name' => 'Clean Code',
                'price' => 4200,
                'stock' => 25,
                'description' => 'A handbook of agile software craftsmanship.',
            ],
            [
                'category_id' => $categories['books'],
                'name' => 'The Pragmatic Programmer',
                'price' => 4500,
                'stock' => 18,
                'description' => 'Your journey to mastery in software development.',
            ],
            [
                'category_id' => $categories['books'],
                'name' => 'Laravel Up & Running',
                'price' => 4800,
                'stock' => 15,
                'description' => 'A framework for building modern PHP apps.',
            ],
            [
                'category_id' => $categories['clothing'],
                'name' => 'Cotton T-Shirt',
                'price' => 1800,
                'stock' => 100,
                'description' => 'Soft 100% cotton crew-neck t-shirt.',
            ],
            [
                'category_id' => $categories['clothing'],
                'name' => 'Denim Jacket',
                'price' => 6500,
                'stock' => 35,
                'description' => 'Classic fit blue denim jacket.',
            ],
            [
                'category_id' => $categories['clothing'],
                'name' => 'Running Sneakers',
                'price' => 8900,
                'stock' => 22,
                'description' => 'Lightweight breathable sneakers for daily runs.',
            ],
        ];

        foreach ($products as $product) {
            Product::query()->firstOrCreate(
                [
                    'name' => $product['name'],
                    'created_by' => $user->id,
                ],
                [
                    ...$product,
                    'created_by' => $user->id,
                ]
            );
        }
    }
}
