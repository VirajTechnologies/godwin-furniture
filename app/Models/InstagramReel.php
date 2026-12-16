<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class InstagramReel extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'caption',
        'reel_url',
        'shortcode',
        'thumbnail_path',
        'video_path',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function thumbnailUrl(): string
    {
        if ($this->thumbnail_path) {
            if (str_starts_with($this->thumbnail_path, 'http://') || str_starts_with($this->thumbnail_path, 'https://')) {
                return $this->thumbnail_path;
            }

            return asset(ltrim($this->thumbnail_path, '/'));
        }

        return 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=700';
    }

    public function videoUrl(): ?string
    {
        if (! $this->video_path) {
            return null;
        }

        if (str_starts_with($this->video_path, 'http://') || str_starts_with($this->video_path, 'https://')) {
            return $this->video_path;
        }

        return asset(ltrim($this->video_path, '/'));
    }

    public function embedUrl(): ?string
    {
        return $this->shortcode
            ? "https://www.instagram.com/reel/{$this->shortcode}/embed/captioned/"
            : null;
    }

    public function permalink(): string
    {
        if ($this->reel_url) {
            return $this->reel_url;
        }

        if ($this->shortcode) {
            return "https://www.instagram.com/reel/{$this->shortcode}/";
        }

        $username = trim((string) config('services.instagram.username', 'godwin_groups'), '@ ');

        return "https://www.instagram.com/{$username}/reels/";
    }

    public static function extractShortcode(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('#/(?:reel|reels|p)/([A-Za-z0-9_-]+)#', $url, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
