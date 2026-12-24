<?php

namespace App\Support;

final class BlogSeo
{
    public static function plain(string $value): string
    {
        $value = preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is', ' ', $value);
        $value = html_entity_decode(strip_tags(preg_replace('~<[^>]+>~', ' ', $value)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    }

    public static function pageUrl(string $path): string
    {
        $appUrl = rtrim((string) config('app.url'), '/');
        if (!$appUrl || str_contains($appUrl, 'localhost') || str_contains($appUrl, '127.0.0.1')) {
            return url($path);
        }

        return $appUrl.($path === '/' ? '' : '/'.ltrim($path, '/'));
    }

    public static function breadcrumbs(array $items): array
    {
        $elements = [];
        foreach (array_values($items) as $index => [$name, $path]) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $name,
                'item' => self::pageUrl($path),
            ];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $elements];
    }

    public static function article(string $headline, string $description, string $path, ?string $image = null, ?string $published = null): array
    {
        $organization = ['@type' => 'Organization', 'name' => 'Go Deep Africa Safari'];
        $article = [
            '@type' => 'Article',
            'headline' => self::plain($headline),
            'description' => self::plain($description),
            'author' => $organization,
            'publisher' => $organization + ['logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo/logo.png')]],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => self::pageUrl($path)],
        ];
        if ($image) {
            $article['image'] = $image;
        }
        if ($published) {
            $article['datePublished'] = $published;
        }

        return $article;
    }

    public static function json(array $nodes): string
    {
        return json_encode([
            '@context' => 'https://schema.org',
            '@graph' => $nodes,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
    }
}
