<?php

namespace App\Http\Controllers;

use App\Models\Museum;
use Illuminate\Http\Request;

class MuseumController extends Controller
{
    /**
     * Display a listing of museums.
     */
    public function index()
    {
        $museums = Museum::orderBy('name', 'asc')->get();

        return view('museums.index', compact('museums'));
    }

    /**
     * Show the form for creating a new museum.
     */
    public function create()
    {
        return view('museums.create');
    }

    /**
     * Store a newly created museum in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Museum::create([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('museums.index')
            ->with('success', 'Museum created successfully.');
    }

    /**
     * Display the specified museum.
     */
    public function show(Museum $museum)
    {
        $museum->load('exhibitions');

        return view('museums.show', compact('museum'));
    }

    /**
     * Show the form for editing the specified museum.
     */
    public function edit(Museum $museum)
    {
        return view('museums.edit', compact('museum'));
    }

    /**
     * Update the specified museum in database.
     */
    public function update(Request $request, Museum $museum)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $museum->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('museums.index')
            ->with('success', 'Museum updated successfully.');
    }

    /**
     * Remove the specified museum from database.
     */
    public function destroy(Museum $museum)
    {
        $museum->delete();

        return redirect()
            ->route('museums.index')
            ->with('success', 'Museum deleted successfully.');
    }
}
