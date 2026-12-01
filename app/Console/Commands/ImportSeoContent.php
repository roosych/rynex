<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\Service;
use App\Models\Town;
use App\Support\ContentRenderer;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * Loads the local-SEO copy from database/content into the admin-managed tables.
 *
 *   php artisan content:import --dry-run          # show what would change
 *   php artisan content:import                    # apply (asks for confirmation)
 *   php artisan content:import --only=services    # services | posts | towns
 *
 * Idempotent: matches rows by slug. Services are only updated (never created).
 * Town "recent jobs" / "reviews" already filled in the admin are never overwritten.
 * After the import the admin is the source of truth again.
 */
class ImportSeoContent extends Command
{
    protected $signature = 'content:import {--dry-run : Only report what would change} {--only= : services, posts or towns} {--force : Skip the confirmation prompt}';

    protected $description = 'Import local-SEO copy (services, blog posts, town pages) from database/content';

    private string $dir;

    public function handle(): int
    {
        $this->dir = database_path('content');
        $only = $this->option('only');
        $dry  = (bool) $this->option('dry-run');

        if (! $dry && ! $this->option('force') && ! $this->confirm('Write content to the database (' . config('database.default') . ')? Make a DB backup first.')) {
            return self::FAILURE;
        }

        if (! $only || $only === 'services') {
            $this->services($dry);
        }
        if (! $only || $only === 'posts') {
            $this->posts($dry);
        }
        if (! $only || $only === 'towns') {
            $this->towns($dry);
        }

        $this->newLine();
        $this->info($dry ? 'Dry run — nothing was written.' : 'Done.');

        return self::SUCCESS;
    }

    private function services(bool $dry): void
    {
        $rows = [];
        foreach (require $this->dir . '/services.php' as $slug => $meta) {
            $html    = $this->html("services/{$slug}.html");
            $service = Service::where('slug', $slug)->first();

            if (! $service) {
                $rows[] = [$slug, 'MISSING — skipped (create it in admin first)', ContentRenderer::wordCount($html)];
                continue;
            }

            $data = [
                'title'            => $meta['title'],
                'meta_title'       => $meta['meta_title'],
                'meta_description' => $meta['meta_description'],
                'excerpt'          => $meta['excerpt'],
                'content'          => $html,
            ];
            $changed = $this->changedKeys($service, $data);
            if (! $dry && $changed) {
                $service->update($data);
            }
            $rows[] = [$slug, $changed ? 'update: ' . implode(', ', $changed) : 'unchanged', ContentRenderer::wordCount($html)];
        }

        $this->line('<comment>Services</comment>');
        $this->table(['slug', 'action', 'words'], $rows);
    }

    private function posts(bool $dry): void
    {
        $config = require $this->dir . '/posts.php';
        $rows   = [];

        foreach ($config['posts'] as $slug => $meta) {
            $html = $this->html("posts/{$slug}.html");
            $post = Post::where('slug', $slug)->first();

            $data = [
                'title'            => $meta['title'],
                'meta_title'       => $meta['meta_title'],
                'meta_description' => $meta['meta_description'],
                'category'         => $meta['category'],
                'related_services' => $meta['related_services'],
                'content'          => $html,
            ];

            if ($post) {
                $changed = $this->changedKeys($post, $data);
                if (! $dry && $changed) {
                    $post->update($data);
                }
                $rows[] = [$slug, $changed ? 'update: ' . implode(', ', $changed) : 'unchanged', ContentRenderer::wordCount($html)];
            } else {
                if (! $dry) {
                    Post::create($data + [
                        'slug'         => $slug,
                        'published_at' => Carbon::parse($meta['published_at']),
                        'is_active'    => true,
                    ]);
                }
                $rows[] = [$slug, 'create', ContentRenderer::wordCount($html)];
            }
        }

        // Existing posts: only link them to services / fix wording; content otherwise untouched.
        foreach ($config['relate'] as $slug => $services) {
            $post = Post::where('slug', $slug)->first();
            if (! $post) {
                $rows[] = [$slug, 'not found — skipped', '-'];
                continue;
            }
            $data = ['related_services' => $services];
            foreach ($config['patches'][$slug] ?? [] as $field => $replacements) {
                $data[$field] = str_replace(array_keys($replacements), array_values($replacements), (string) $post->{$field});
            }
            $changed = $this->changedKeys($post, $data);
            if (! $dry && $changed) {
                $post->update($data);
            }
            $rows[] = [$slug, $changed ? 'update: ' . implode(', ', $changed) : 'unchanged', ContentRenderer::wordCount($post->content)];
        }

        $this->line('<comment>Blog posts</comment>');
        $this->table(['slug', 'action', 'words'], $rows);
    }

    private function towns(bool $dry): void
    {
        $rows = [];
        foreach (require $this->dir . '/towns.php' as $slug => $meta) {
            $html = $this->html("towns/{$slug}.html");
            $town = Town::where('slug', $slug)->first();

            $data = [
                'name'             => $meta['name'],
                'meta_title'       => $meta['meta_title'],
                'meta_description' => $meta['meta_description'],
                'nearby'           => $meta['nearby'],
                'sort_order'       => $meta['sort_order'],
                'content'          => $html,
            ];

            if ($town) {
                $changed = $this->changedKeys($town, $data);
                if (! $dry && $changed) {
                    $town->update($data); // recent_jobs / reviews are left as edited in admin
                }
                $rows[] = [$slug, $changed ? 'update: ' . implode(', ', $changed) : 'unchanged', ContentRenderer::wordCount($html)];
            } else {
                if (! $dry) {
                    Town::create($data + ['slug' => $slug, 'is_active' => true]);
                }
                $rows[] = [$slug, 'create', ContentRenderer::wordCount($html)];
            }
        }

        $this->line('<comment>Town pages</comment>');
        $this->table(['slug', 'action', 'words'], $rows);
    }

    private function html(string $relative): string
    {
        return trim(file_get_contents($this->dir . '/' . $relative));
    }

    /** @return list<string> */
    private function changedKeys($model, array $data): array
    {
        return array_keys(array_filter($data, fn ($value, $key) => (string) $model->{$key} !== (string) $value, ARRAY_FILTER_USE_BOTH));
    }
}
