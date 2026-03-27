<?php

use App\Livewire\App\History;
use App\Models\HistoryCategory;
use App\Models\User;
use Livewire\Livewire;

it('can filter history by category', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $category1 = HistoryCategory::factory()->create(['name' => 'Category 1']);
    $category2 = HistoryCategory::factory()->create(['name' => 'Category 2']);

    // Create some history records
    \App\Models\History::factory()->create([
        'history_category_id' => $category1->id,
        'description' => 'Test action 1',
    ]);

    \App\Models\History::factory()->create([
        'history_category_id' => $category2->id,
        'description' => 'Test action 2',
    ]);

    Livewire::test(History::class)
        ->set('selectedCategory', $category1->id)
        ->assertSee('Test action 1')
        ->assertDontSee('Test action 2');
});

it('can search history by description', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $category = HistoryCategory::factory()->create();

    \App\Models\History::factory()->create([
        'history_category_id' => $category->id,
        'description' => 'User login action',
    ]);

    \App\Models\History::factory()->create([
        'history_category_id' => $category->id,
        'description' => 'Report created',
    ]);

    Livewire::test(History::class)
        ->set('search', 'login')
        ->assertSee('User login action')
        ->assertDontSee('Report created');
});

it('can reset all filters', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $category = HistoryCategory::factory()->create();

    Livewire::test(History::class)
        ->set('selectedCategory', $category->id)
        ->set('search', 'test')
        ->set('startDate', '2024-01-01')
        ->set('endDate', '2024-12-31')
        ->call('resetFilters')
        ->assertSet('selectedCategory', '')
        ->assertSet('search', '')
        ->assertSet('startDate', '')
        ->assertSet('endDate', '');
});
