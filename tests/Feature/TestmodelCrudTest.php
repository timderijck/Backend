<?php

use App\Models\Testmodel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\{get, post, put, delete};

uses(RefreshDatabase::class);

it('can display the list of testmodels', function () {
    Testmodel::create(['title' => 'Test 1', 'content' => 'Content 1']);
    
    get(route('testmodels.index'))
        ->assertSuccessful()
        ->assertSee('Test 1');
});

it('can show the create form', function () {
    get(route('testmodels.create'))
        ->assertSuccessful()
        ->assertSee('Nieuw Item Toevoegen');
});

it('can store a new testmodel', function () {
    post(route('testmodels.store'), [
        'title' => 'New Title',
        'content' => 'New Content'
    ])
    ->assertRedirect(route('testmodels.index'));

    $this->assertDatabaseHas('testmodels', [
        'title' => 'New Title'
    ]);
});

it('can show a specific testmodel', function () {
    $test = Testmodel::create(['title' => 'Specific Test', 'content' => 'Specific Content']);

    get(route('testmodels.show', $test))
        ->assertSuccessful()
        ->assertSee('Specific Test')
        ->assertSee('Specific Content');
});

it('can show the edit form', function () {
    $test = Testmodel::create(['title' => 'Edit Me', 'content' => 'Some Content']);

    get(route('testmodels.edit', $test))
        ->assertSuccessful()
        ->assertSee('Item Bewerken')
        ->assertSee('Edit Me');
});

it('can update a testmodel', function () {
    $test = Testmodel::create(['title' => 'Old Title', 'content' => 'Old Content']);

    put(route('testmodels.update', $test), [
        'title' => 'Updated Title',
        'content' => 'Updated Content'
    ])
    ->assertRedirect(route('testmodels.index'));

    $this->assertDatabaseHas('testmodels', [
        'id' => $test->id,
        'title' => 'Updated Title'
    ]);
});

it('can delete a testmodel', function () {
    $test = Testmodel::create(['title' => 'Delete Me', 'content' => 'Content']);

    delete(route('testmodels.destroy', $test))
        ->assertRedirect(route('testmodels.index'));

    $this->assertDatabaseMissing('testmodels', [
        'id' => $test->id
    ]);
});
