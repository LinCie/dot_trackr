<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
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

        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Books', 'slug' => 'books'],
            ['name' => 'Clothing', 'slug' => 'clothing'],
        ];

        foreach ($categories as $category) {
            Category::query()->firstOrCreate(
                [
                    'slug' => $category['slug'],
                    'created_by' => $user->id,
                ],
                [
                    ...$category,
                    'created_by' => $user->id,
                ]
            );
        }
    }
}
