<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;
use App\Models\Town;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $posts    = Post::where('is_active', true)->orderByDesc('published_at')->get();
        $towns    = Town::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        // Listing pages change whenever one of their items does.
        $latestService = $services->max('updated_at');
        $latestPost    = $posts->max('updated_at');
        $latestTown    = $towns->max('updated_at');
        $latestAny     = collect([$latestService, $latestPost, $latestTown])->filter()->max();

        $sitemap = Sitemap::create();

        $add = function (string $url, float $priority, string $freq, $lastmod = null) use ($sitemap) {
            $tag = Url::create($url)->setPriority($priority)->setChangeFrequency($freq);
            if ($lastmod) {
                $tag->setLastModificationDate($lastmod);
            }
            $sitemap->add($tag);
        };

        $add(route('home'), 1.0, Url::CHANGE_FREQUENCY_WEEKLY, $latestAny);
        $add(route('services.index'), 0.9, Url::CHANGE_FREQUENCY_MONTHLY, $latestService);
        $add(route('booking'), 0.8, Url::CHANGE_FREQUENCY_MONTHLY);
        $add(route('about'), 0.6, Url::CHANGE_FREQUENCY_MONTHLY);
        $add(route('blog.index'), 0.6, Url::CHANGE_FREQUENCY_WEEKLY, $latestPost);

        foreach ($services as $service) {
            $add(route('services.show', $service->slug), 0.9, Url::CHANGE_FREQUENCY_MONTHLY, $service->updated_at);
        }

        foreach ($towns as $town) {
            $add(route('towns.show', $town->slug), 0.8, Url::CHANGE_FREQUENCY_MONTHLY, $town->updated_at);
        }

        foreach ($posts as $post) {
            $add(route('blog.show', $post->slug), 0.6, Url::CHANGE_FREQUENCY_MONTHLY, $post->updated_at);
        }

        $add(route('privacy'), 0.2, Url::CHANGE_FREQUENCY_YEARLY);

        return $sitemap->toResponse(request());
    }
}
