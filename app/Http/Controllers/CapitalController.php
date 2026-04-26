<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Capital;

class CapitalController extends Controller
{
    public function index()
    {
        $capitals = Capital::latest()->get();
        return view('capital.index', compact('capitals'));
    }

    public function create()
    {
        return view('capital.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Capital::create($request->all());

        return redirect()->route('capital.index')->with('success', 'Capital added successfully');
    }

    public function edit(Capital $capital)
    {
        return view('capital.edit', compact('capital'));
    }

    public function update(Request $request, Capital $capital)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $capital->update($request->all());

        return redirect()->route('capital.index')->with('success', 'Capital updated successfully');
    }

    public function destroy(Capital $capital)
    {
        $capital->delete();
        return redirect()->route('capital.index')->with('success', 'Capital deleted successfully');
    }
}
