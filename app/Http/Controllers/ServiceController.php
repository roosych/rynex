<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Post;
use App\Models\Service;
use App\Models\ZipCode;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->with('media')->get();

        return view('pages.services.index', compact('services'));
    }

    public function show(string $slug)
    {
        $service     = Service::where('slug', $slug)->where('is_active', true)->with('media')->firstOrFail();
        $allServices = Service::where('is_active', true)->orderBy('sort_order')->with('media')->get();

        $relatedSlugs    = config('local-seo.related_services.' . $service->slug, []);
        $relatedServices = $allServices->whereIn('slug', $relatedSlugs)
            ->sortBy(fn ($s) => array_search($s->slug, $relatedSlugs))
            ->values();

        $relatedPosts = Post::where('is_active', true)
            ->where('related_services', 'like', '%' . $service->slug . '%')
            ->orderByDesc('published_at')
            ->get()
            ->filter(fn (Post $p) => in_array($service->slug, $p->relatedServiceSlugs(), true))
            ->values();

        $services = $allServices;
        $zipCodes = ZipCode::where('is_active', true)->orderBy('sort_order')->orderBy('code')->get();
        $brands   = Brand::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('pages.services.show', compact('service', 'allServices', 'services', 'relatedServices', 'relatedPosts', 'zipCodes', 'brands'));
    }
}
