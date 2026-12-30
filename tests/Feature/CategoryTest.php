<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_category(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Peripherals',
            'slug' => 'peripherals',
        ]);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('categories', [
            'name' => 'Peripherals',
            'slug' => 'peripherals',
        ]);
    }

    public function test_authenticated_user_can_delete_empty_category(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Empty Category',
            'slug' => 'empty-category',
        ]);

        $response = $this->actingAs($user)->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_deleting_category_with_linked_products_is_blocked_gracefully(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Hardware',
            'slug' => 'hardware',
        ]);
        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'SSD 1TB',
            'price' => 1000000,
            'stock' => 3,
        ]);

        $response = $this->actingAs($user)->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);
    }
}
