<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * The blog posts in resources/content/blog.php, newest first, in one shape:
 * slug, title, category, location, read_time, published (Carbon), photo, intro, keywords,
 * tour, destination, blocks (each with a type) and contents (the H2s, for the contents list).
 */
class Blog
{
    private static ?Collection $posts = null;

    public static function all(): Collection
    {
        return self::$posts ??= collect(require resource_path('content/blog.php'))
            ->map(fn (array $post, string $slug) => self::normalise($slug, $post))
            ->sortByDesc(fn (array $post) => $post['published']->timestamp)
            ->values();
    }

    public static function find(string $slug): ?array
    {
        return self::all()->firstWhere('slug', $slug);
    }

    private static function normalise(string $slug, array $post): array
    {
        $blocks = [];

        // Older posts are written as sections; newer ones as a flat body.
        foreach ($post['sections'] ?? [] as $section) {
            $blocks[] = ['type' => 'h2', 'text' => $section['heading']];
            foreach ($section['paragraphs'] as $paragraph) {
                $blocks[] = $paragraph;
            }
        }
        foreach ($post['body'] ?? [] as $item) {
            $blocks[] = $item;
        }

        $blocks = array_map(function ($block) {
            if (is_string($block)) {
                return ['type' => 'p', 'text' => $block];
            }
            if (in_array($block['type'] ?? null, ['h2', 'h3'], true)) {
                $block['id'] = Str::slug($block['text']);
            }

            return $block;
        }, $blocks);

        return [
            'slug' => $slug,
            'title' => $post['title'],
            'category' => $post['category'] ?? null,
            'location' => $post['location'] ?? null,
            'read_time' => $post['read_time'] ?? null,
            'published' => Carbon::parse($post['date']),
            'photo' => $post['photo'] ?? null,
            'intro' => $post['intro'] ?? null,
            'keywords' => $post['keywords'] ?? null,
            'tour' => $post['tour'] ?? null,
            'destination' => $post['destination'] ?? null,
            'blocks' => $blocks,
            'contents' => collect($blocks)->where('type', 'h2')->map(fn ($block) => ['id' => $block['id'], 'text' => $block['text']])->values()->all(),
        ];
    }
}
