<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_product_with_valid_category(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $response = $this->actingAs($user)->post(route('products.store'), [
            'category_id' => $category->id,
            'name' => 'Mechanical Keyboard',
            'price' => 150000,
            'stock' => 10,
            'description' => 'Tactile switches',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('products', [
            'category_id' => $category->id,
            'name' => 'Mechanical Keyboard',
            'price' => 150000,
            'stock' => 10,
        ]);
    }

    public function test_creating_product_fails_when_category_does_not_exist(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('products.store'), [
            'category_id' => 99999,
            'name' => 'Ghost Product',
            'price' => 5000,
            'stock' => 1,
        ]);

        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('products', [
            'name' => 'Ghost Product',
        ]);
    }

    public function test_authenticated_user_can_update_product(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Books',
            'slug' => 'books',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Old Title',
            'price' => 10000,
            'stock' => 5,
            'description' => 'First edition',
        ]);

        $response = $this->actingAs($user)->put(route('products.update', $product), [
            'category_id' => $category->id,
            'name' => 'New Title',
            'price' => 12000,
            'stock' => 8,
            'description' => 'Second edition',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'New Title',
            'price' => 12000,
            'stock' => 8,
        ]);
    }

    public function test_authenticated_user_can_delete_product(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Accessories',
            'slug' => 'accessories',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'USB Cable',
            'price' => 25000,
            'stock' => 20,
        ]);

        $response = $this->actingAs($user)->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
