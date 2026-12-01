<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Town;
use App\Settings\LocalSettings;

class TownController extends Controller
{
    public function show(string $slug)
    {
        $town     = Town::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();

        $activeTowns = Town::where('is_active', true)->pluck('slug')->all();
        $nearby = collect($town->nearbyNames())->map(fn ($name) => [
            'name' => $name,
            'url'  => in_array(LocalSettings::townSlug($name), $activeTowns, true)
                ? route('towns.show', LocalSettings::townSlug($name))
                : null,
        ]);

        return view('pages.towns.show', compact('town', 'services', 'nearby'));
    }
}
