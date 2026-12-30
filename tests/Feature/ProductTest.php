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
            'created_by' => $user->id,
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
            'created_by' => $user->id,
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
            'created_by' => $user->id,
            'name' => 'Books',
            'slug' => 'books',
        ]);
        $product = Product::query()->create([
            'created_by' => $user->id,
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
            'created_by' => $user->id,
            'name' => 'Accessories',
            'slug' => 'accessories',
        ]);
        $product = Product::query()->create([
            'created_by' => $user->id,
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

    public function test_user_can_only_see_their_own_products(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownerCategory = Category::query()->create([
            'created_by' => $owner->id,
            'name' => 'Owner Category',
            'slug' => 'owner-category',
        ]);
        $otherCategory = Category::query()->create([
            'created_by' => $otherUser->id,
            'name' => 'Other Category',
            'slug' => 'other-category',
        ]);

        Product::query()->create([
            'created_by' => $owner->id,
            'category_id' => $ownerCategory->id,
            'name' => 'Owner Product',
            'price' => 1000,
            'stock' => 5,
        ]);
        Product::query()->create([
            'created_by' => $otherUser->id,
            'category_id' => $otherCategory->id,
            'name' => 'Other Product',
            'price' => 2000,
            'stock' => 3,
        ]);

        $response = $this->actingAs($owner)->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('Owner Product');
        $response->assertDontSee('Other Product');
    }

    public function test_user_cannot_view_edit_update_or_delete_another_users_product(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownerCategory = Category::query()->create([
            'created_by' => $owner->id,
            'name' => 'Owner Category',
            'slug' => 'owner-category',
        ]);
        $otherCategory = Category::query()->create([
            'created_by' => $otherUser->id,
            'name' => 'Other Category',
            'slug' => 'other-category',
        ]);
        $product = Product::query()->create([
            'created_by' => $owner->id,
            'category_id' => $ownerCategory->id,
            'name' => 'Private Product',
            'price' => 1000,
            'stock' => 5,
        ]);

        $this->actingAs($otherUser)->get(route('products.show', $product))->assertForbidden();
        $this->actingAs($otherUser)->get(route('products.edit', $product))->assertForbidden();
        $this->actingAs($otherUser)->put(route('products.update', $product), [
            'category_id' => $otherCategory->id,
            'name' => 'Hacked Product',
            'price' => 1,
            'stock' => 1,
        ])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('products.destroy', $product))->assertForbidden();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Private Product',
        ]);
    }

    public function test_user_cannot_create_product_with_another_users_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownerCategory = Category::query()->create([
            'created_by' => $owner->id,
            'name' => 'Owner Category',
            'slug' => 'owner-category',
        ]);

        $response = $this->actingAs($otherUser)->post(route('products.store'), [
            'category_id' => $ownerCategory->id,
            'name' => 'Unauthorized Product',
            'price' => 5000,
            'stock' => 1,
        ]);

        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('products', [
            'name' => 'Unauthorized Product',
        ]);
    }
}
