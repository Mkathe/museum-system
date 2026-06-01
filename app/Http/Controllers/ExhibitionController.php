<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Museum;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    /**
     * Display a listing of exhibitions.
     * Also handles filtering by selected museum.
     */
    public function index(Request $request)
    {
        $museums = Museum::orderBy('name', 'asc')->get();

        $query = Exhibition::with('museum')
            ->orderBy('date', 'asc');

        if ($request->filled('museum_id')) {
            $query->where('museum_id', $request->museum_id);
        }

        $exhibitions = $query->get();

        return view('exhibitions.index', compact('exhibitions', 'museums'));
    }

    /**
     * Show the form for creating a new exhibition.
     */
    public function create()
    {
        $museums = Museum::orderBy('name', 'asc')->get();

        return view('exhibitions.create', compact('museums'));
    }

    /**
     * Store a newly created exhibition in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'museum_id' => 'required|exists:museums,id',
        ]);

        Exhibition::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'museum_id' => $request->museum_id,
        ]);

        return redirect()
            ->route('exhibitions.index')
            ->with('success', 'Exhibition created successfully.');
    }

    /**
     * Display the specified exhibition.
     */
    public function show(Exhibition $exhibition)
    {
        $exhibition->load('museum');

        return view('exhibitions.show', compact('exhibition'));
    }

    /**
     * Show the form for editing the specified exhibition.
     */
    public function edit(Exhibition $exhibition)
    {
        $museums = Museum::orderBy('name', 'asc')->get();

        return view('exhibitions.edit', compact('exhibition', 'museums'));
    }

    /**
     * Update the specified exhibition in database.
     */
    public function update(Request $request, Exhibition $exhibition)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'museum_id' => 'required|exists:museums,id',
        ]);

        $exhibition->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'museum_id' => $request->museum_id,
        ]);

        return redirect()
            ->route('exhibitions.index')
            ->with('success', 'Exhibition updated successfully.');
    }

    /**
     * Remove the specified exhibition from database.
     */
    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();

        return redirect()
            ->route('exhibitions.index')
            ->with('success', 'Exhibition deleted successfully.');
    }
}
