<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_category_pages(): void
    {
        $category = Category::create(['name' => 'Office']);

        $this->get(route('admin.categories.index'))->assertRedirect('/admin/auth');
        $this->get(route('admin.categories.create'))->assertRedirect('/admin/auth');
        $this->post(route('admin.categories.store'), ['name' => 'Food'])->assertRedirect('/admin/auth');
        $this->get(route('admin.categories.edit', $category))->assertRedirect('/admin/auth');
        $this->put(route('admin.categories.update', $category), ['name' => 'Supplies'])
            ->assertRedirect('/admin/auth');
    }

    public function test_authenticated_admin_can_view_categories(): void
    {
        Category::create(['name' => 'Hardware']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSeeText('Hardware')
            ->assertViewHas('categories');
    }

    public function test_category_can_be_created_with_a_trimmed_name(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.categories.store'), ['name' => '  Food  '])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Food']);
    }

    public function test_category_name_is_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['name' => ''])
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');
    }

    public function test_category_name_cannot_exceed_100_characters(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['name' => str_repeat('م', 101)])
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');
    }

    public function test_duplicate_category_name_has_a_friendly_validation_error(): void
    {
        Category::create(['name' => 'Food']);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['name' => 'Food'])
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_unique_constraint_race_returns_a_validation_error(): void
    {
        $this->actingAs(User::factory()->create());

        Category::creating(static function (Category $category): void {
            DB::table('categories')->insert([
                'name' => $category->name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        try {
            $response = $this->from(route('admin.categories.create'))
                ->post(route('admin.categories.store'), ['name' => 'Race']);
        } finally {
            Category::flushEventListeners();
        }

        $response->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');
    }

    public function test_category_can_be_updated(): void
    {
        $category = Category::create(['name' => 'Office']);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.categories.update', $category), ['name' => 'Supplies'])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Supplies',
        ]);
    }

    public function test_updating_category_with_its_current_name_is_allowed(): void
    {
        $category = Category::create(['name' => 'Office']);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.categories.update', $category), ['name' => 'Office'])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionDoesntHaveErrors('name');
    }

    public function test_categories_are_alphabetical_and_paginated_by_20(): void
    {
        foreach (range(25, 1) as $number) {
            Category::create(['name' => sprintf('Category %02d', $number)]);
        }

        $this->actingAs(User::factory()->create())
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertViewHas('categories', function ($categories): bool {
                return $categories->total() === 25
                    && $categories->count() === 20
                    && $categories->first()->name === 'Category 01'
                    && $categories->last()->name === 'Category 20';
            });

        $this->get(route('admin.categories.index', ['page' => 2]))
            ->assertViewHas('categories', function ($categories): bool {
                return $categories->count() === 5
                    && $categories->first()->name === 'Category 21';
            });
    }
}
