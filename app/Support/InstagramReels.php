<?php

namespace App\Support;

use App\Models\InstagramReel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Throwable;

class InstagramReels
{
    /**
     * Fetch reels for the configured Instagram account with safe caching and fallbacks.
     *
     * @return list<array{
     *     id: string,
     *     shortcode: ?string,
     *     caption: string,
     *     thumbnail: string,
     *     video_url: ?string,
     *     embed_url: ?string,
     *     permalink: string,
     *     is_fallback: bool
     * }>
     */
    public static function fetch(int $limit = 8): array
    {
        $dbReels = self::fetchFromDatabase($limit);
        if ($dbReels !== []) {
            return $dbReels;
        }

        $username = trim((string) config('services.instagram.username', 'godwin_groups'), '@ ');
        $token = trim((string) config('services.instagram.access_token', ''));
        $userId = trim((string) config('services.instagram.user_id', 'me')) ?: 'me';
        $configuredUrls = self::parseConfiguredUrls((string) config('services.instagram.reel_urls', ''));

        $cacheKey = 'store_instagram_reels_'.md5($username.'|'.($token !== '' ? 'graph' : 'pub').'|'.implode(',', $configuredUrls).'|'.$limit);

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($username, $token, $userId, $configuredUrls, $limit): array {
            if ($token !== '') {
                $graphReels = self::fetchFromGraphApi($token, $userId, $limit);
                if ($graphReels !== []) {
                    return $graphReels;
                }
            }

            if ($configuredUrls !== []) {
                $manualReels = self::buildFromUrls($configuredUrls, $username, $limit);
                if ($manualReels !== []) {
                    return $manualReels;
                }
            }

            $publicReels = self::fetchFromPublicProfile($username, $limit);
            if ($publicReels !== []) {
                return $publicReels;
            }

            return self::fallbackReels($username);
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function fetchFromDatabase(int $limit): array
    {
        try {
            if (! Schema::hasTable('instagram_reels')) {
                return [];
            }

            return InstagramReel::query()
                ->active()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->limit($limit)
                ->get()
                ->map(static fn (InstagramReel $reel): array => [
                    'id' => 'db_'.$reel->id,
                    'shortcode' => $reel->shortcode,
                    'caption' => $reel->caption,
                    'thumbnail' => $reel->thumbnailUrl(),
                    'video_url' => $reel->videoUrl(),
                    'embed_url' => $reel->embedUrl(),
                    'permalink' => $reel->permalink(),
                    'is_fallback' => false,
                ])
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function fetchFromGraphApi(string $token, string $userId, int $limit): array
    {
        try {
            $response = Http::timeout(4)
                ->acceptJson()
                ->get("https://graph.instagram.com/{$userId}/media", [
                    'fields' => 'id,caption,media_type,media_product_type,media_url,thumbnail_url,permalink,timestamp',
                    'access_token' => $token,
                    'limit' => max(12, $limit * 2),
                ]);

            if (! $response->successful()) {
                return [];
            }

            $items = [];
            foreach ($response->json('data', []) as $media) {
                $type = strtoupper((string) ($media['media_type'] ?? ''));
                $productType = strtoupper((string) ($media['media_product_type'] ?? ''));
                if ($type !== 'VIDEO' && $productType !== 'REELS') {
                    continue;
                }

                $permalink = (string) ($media['permalink'] ?? '');
                $shortcode = self::extractShortcode($permalink);
                $thumbnail = (string) ($media['thumbnail_url'] ?? $media['media_url'] ?? '');
                if ($thumbnail === '') {
                    continue;
                }

                $items[] = [
                    'id' => (string) ($media['id'] ?? uniqid('ig_', true)),
                    'shortcode' => $shortcode,
                    'caption' => trim((string) ($media['caption'] ?? 'GODWIN Furniture Reel')),
                    'thumbnail' => $thumbnail,
                    'video_url' => ! empty($media['media_url']) ? (string) $media['media_url'] : null,
                    'embed_url' => $shortcode ? "https://www.instagram.com/reel/{$shortcode}/embed/captioned/" : null,
                    'permalink' => $permalink !== '' ? $permalink : 'https://www.instagram.com/godwin_groups/reels/',
                    'is_fallback' => false,
                ];

                if (count($items) >= $limit) {
                    break;
                }
            }

            return $items;
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function fetchFromPublicProfile(string $username, int $limit): array
    {
        try {
            $response = Http::timeout(3)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                    'x-ig-app-id' => '936619743392459',
                    'Accept' => 'application/json',
                ])
                ->get('https://i.instagram.com/api/v1/users/web_profile_info/', [
                    'username' => $username,
                ]);

            if (! $response->successful()) {
                return [];
            }

            $edges = $response->json('data.user.edge_owner_to_timeline_media.edges', []);
            if (! is_array($edges) || $edges === []) {
                return [];
            }

            $items = [];
            foreach ($edges as $edge) {
                $node = $edge['node'] ?? null;
                if (! is_array($node) || empty($node['is_video'])) {
                    continue;
                }

                $shortcode = (string) ($node['shortcode'] ?? '');
                if ($shortcode === '') {
                    continue;
                }

                $caption = (string) ($node['edge_media_to_caption']['edges'][0]['node']['text'] ?? 'GODWIN Furniture Reel');
                $thumbnail = (string) ($node['display_url'] ?? $node['thumbnail_src'] ?? '');
                if ($thumbnail === '') {
                    continue;
                }

                $items[] = [
                    'id' => (string) ($node['id'] ?? $shortcode),
                    'shortcode' => $shortcode,
                    'caption' => trim($caption),
                    'thumbnail' => $thumbnail,
                    'video_url' => ! empty($node['video_url']) ? (string) $node['video_url'] : null,
                    'embed_url' => "https://www.instagram.com/reel/{$shortcode}/embed/captioned/",
                    'permalink' => "https://www.instagram.com/reel/{$shortcode}/",
                    'is_fallback' => false,
                ];

                if (count($items) >= $limit) {
                    break;
                }
            }

            return $items;
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @param  list<string>  $urls
     * @return list<array<string, mixed>>
     */
    private static function buildFromUrls(array $urls, string $username, int $limit): array
    {
        $covers = [
            'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=700',
            'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=700',
            'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=700',
            'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&q=80&w=700',
            'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&q=80&w=700',
        ];

        $items = [];
        foreach (array_slice($urls, 0, $limit) as $index => $url) {
            $shortcode = self::extractShortcode($url);
            if (! $shortcode) {
                continue;
            }

            $items[] = [
                'id' => 'cfg_'.$shortcode,
                'shortcode' => $shortcode,
                'caption' => '@'.$username.' · Watch Reel #'.($index + 1),
                'thumbnail' => $covers[$index % count($covers)],
                'video_url' => null,
                'embed_url' => "https://www.instagram.com/reel/{$shortcode}/embed/captioned/",
                'permalink' => "https://www.instagram.com/reel/{$shortcode}/",
                'is_fallback' => false,
            ];
        }

        return $items;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function fallbackReels(string $username): array
    {
        $profileReelsUrl = "https://www.instagram.com/{$username}/reels/";

        return [
            [
                'id' => 'fallback_1',
                'shortcode' => null,
                'caption' => 'Precision CRCA metal sofas & modern living spaces crafted by GODWIN.',
                'thumbnail' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=700',
                'video_url' => null,
                'embed_url' => null,
                'permalink' => $profileReelsUrl,
                'is_fallback' => true,
            ],
            [
                'id' => 'fallback_2',
                'shortcode' => null,
                'caption' => 'Behind the scenes: 7-tank treated steel & powder-coat finish line.',
                'thumbnail' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=700',
                'video_url' => null,
                'embed_url' => null,
                'permalink' => $profileReelsUrl,
                'is_fallback' => true,
            ],
            [
                'id' => 'fallback_3',
                'shortcode' => null,
                'caption' => 'Architectural dining tables & velvet chairs for contemporary homes.',
                'thumbnail' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=700',
                'video_url' => null,
                'embed_url' => null,
                'permalink' => $profileReelsUrl,
                'is_fallback' => true,
            ],
            [
                'id' => 'fallback_4',
                'shortcode' => null,
                'caption' => 'Warm minimalist metal bed frames engineered for silent strength.',
                'thumbnail' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&q=80&w=700',
                'video_url' => null,
                'embed_url' => null,
                'permalink' => $profileReelsUrl,
                'is_fallback' => true,
            ],
            [
                'id' => 'fallback_5',
                'shortcode' => null,
                'caption' => 'Executive desks & ergonomic office setups by @'.$username.'.',
                'thumbnail' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&q=80&w=700',
                'video_url' => null,
                'embed_url' => null,
                'permalink' => $profileReelsUrl,
                'is_fallback' => true,
            ],
        ];
    }

    /**
     * @return list<string>
     */
    private static function parseConfiguredUrls(string $raw): array
    {
        if (trim($raw) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $raw) ?: [])));
    }

    private static function extractShortcode(string $url): ?string
    {
        if (preg_match('#/(?:reel|reels|p)/([A-Za-z0-9_-]+)#', $url, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
