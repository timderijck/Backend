<?php

use App\Models\Dish;

test('it can display the dishes list', function () {
    Dish::factory()->count(3)->create();

    $response = $this->get(route('dishes.index'));

    $response->assertStatus(200);
    $response->assertViewHas('dishes');
});

test('it can display the create dish page', function () {
    $response = $this->get(route('dishes.create'));

    $response->assertStatus(200);
    $response->assertSee('Nieuw Gerecht Toevoegen');
});

test('it can store a new dish', function () {
    $dishData = [
        'name' => 'Pizza Margherita',
        'description' => 'Classic pizza with tomato and mozzarella',
        'price' => 12.50,
        'category' => 'Hoofdgerecht',
    ];

    $response = $this->withoutMiddleware()->post(route('dishes.store'), $dishData);

    $response->assertRedirect(route('dishes.index'));
    $this->assertDatabaseHas('dishes', ['name' => 'Pizza Margherita']);
});

test('it can delete a dish', function () {
    $dish = Dish::factory()->create();

    $response = $this->withoutMiddleware()->delete(route('dishes.destroy', $dish->id));

    $response->assertRedirect(route('dishes.index'));
    $this->assertDatabaseMissing('dishes', ['id' => $dish->id]);
});
