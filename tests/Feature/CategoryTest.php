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
            'created_by' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_delete_empty_category(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'created_by' => $user->id,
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
            'created_by' => $user->id,
            'name' => 'Hardware',
            'slug' => 'hardware',
        ]);
        Product::query()->create([
            'created_by' => $user->id,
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

    public function test_user_can_only_see_their_own_categories(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        Category::query()->create([
            'created_by' => $owner->id,
            'name' => 'Owner Category',
            'slug' => 'owner-category',
        ]);
        Category::query()->create([
            'created_by' => $otherUser->id,
            'name' => 'Other Category',
            'slug' => 'other-category',
        ]);

        $response = $this->actingAs($owner)->get(route('categories.index'));

        $response->assertOk();
        $response->assertSee('Owner Category');
        $response->assertDontSee('Other Category');
    }

    public function test_user_cannot_view_edit_update_or_delete_another_users_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $category = Category::query()->create([
            'created_by' => $owner->id,
            'name' => 'Private Category',
            'slug' => 'private-category',
        ]);

        $this->actingAs($otherUser)->get(route('categories.show', $category))->assertForbidden();
        $this->actingAs($otherUser)->get(route('categories.edit', $category))->assertForbidden();
        $this->actingAs($otherUser)->put(route('categories.update', $category), [
            'name' => 'Hacked',
            'slug' => 'hacked',
        ])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('categories.destroy', $category))->assertForbidden();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Private Category',
        ]);
    }

    public function test_different_users_can_use_same_category_slug(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $this->actingAs($firstUser)->post(route('categories.store'), [
            'name' => 'Electronics',
            'slug' => 'electronics',
        ])->assertRedirect(route('categories.index'));

        $this->actingAs($secondUser)->post(route('categories.store'), [
            'name' => 'Electronics',
            'slug' => 'electronics',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseCount('categories', 2);
    }
}
