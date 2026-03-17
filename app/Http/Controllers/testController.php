<?php

namespace App\Http\Controllers;

use App\Models\Testmodel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class testController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tests = Testmodel::latest()->get();

        return view('testmodels.index', compact('tests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('testmodels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        Testmodel::create($validated);

        return redirect()->route('testmodels.index')
            ->with('success', 'Test item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Testmodel $testmodel): View
    {
        return view('testmodels.show', compact('testmodel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testmodel $testmodel): View
    {
        return view('testmodels.edit', compact('testmodel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Testmodel $testmodel): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $testmodel->update($validated);

        return redirect()->route('testmodels.index')
            ->with('success', 'Test item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testmodel $testmodel): RedirectResponse
    {
        $testmodel->delete();

        return redirect()->route('testmodels.index')
            ->with('success', 'Test item deleted successfully.');
    }
}
