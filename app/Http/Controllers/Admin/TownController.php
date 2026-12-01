<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Town;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TownController extends Controller
{
    public function index()
    {
        $towns = Town::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.towns.index', compact('towns'));
    }

    public function create()
    {
        return view('admin.towns.form', ['town' => new Town(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        Town::create($this->validated($request));

        return redirect()->route('admin.towns.index')->with('success', 'Town page created.');
    }

    public function edit(Town $town)
    {
        return view('admin.towns.form', compact('town'));
    }

    public function update(Request $request, Town $town)
    {
        $town->update($this->validated($request, $town));

        return redirect()->route('admin.towns.index')->with('success', 'Town page updated.');
    }

    public function destroy(Town $town)
    {
        $town->delete();

        return redirect()->route('admin.towns.index')->with('success', 'Town page deleted.');
    }

    private function validated(Request $request, ?Town $town = null): array
    {
        $data = $request->validate([
            'name'             => 'required|string|max:100',
            'slug'             => ['required', 'string', 'max:100', 'regex:/^[a-z0-9-]+$/', Rule::unique('towns', 'slug')->ignore($town?->id)],
            'meta_title'       => 'nullable|string|max:100',
            'meta_description' => 'nullable|string|max:320',
            'content'          => 'nullable|string',
            'recent_jobs'      => 'nullable|string',
            'reviews'          => 'nullable|string',
            'nearby'           => 'nullable|string|max:255',
            'sort_order'       => 'nullable|integer|min:0',
        ]);

        $data['is_active']  = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
