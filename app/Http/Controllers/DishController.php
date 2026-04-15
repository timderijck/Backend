<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDishRequest;
use App\Models\Dish;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DishController extends Controller
{
    public function index(): View
    {
        $dishes = Dish::query()->orderBy('category')->get();

        return view('dishes.index', compact('dishes'));
    }

    public function create(): View
    {
        return view('dishes.create');
    }

    public function store(StoreDishRequest $request): RedirectResponse
    {
        Dish::create($request->validated());

        return redirect()->route('dishes.index')->with('success', 'Gerecht succesvol toegevoegd!');
    }

    public function destroy(Dish|int $dish): RedirectResponse
    {
        if (is_int($dish)) {
            $dish = Dish::findOrFail($dish);
        }

        $dish->delete();

        return redirect()->route('dishes.index')->with('success', 'Gerecht verwijderd.');
    }
}
