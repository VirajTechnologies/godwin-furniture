<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class HomepageBentoTile extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slot',
        'category_id',
        'badge',
        'title',
        'subtitle',
        'cta_label',
        'image_path',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'slot' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function imageUrl(): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }

            return asset(ltrim($this->image_path, '/'));
        }

        $defaults = self::defaultDefinitions();

        return $defaults[$this->slot]['image_path']
            ?? 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=900';
    }

    public function targetUrl(): string
    {
        if ($this->category?->slug) {
            return route('store.catalog', ['category' => $this->category->slug]);
        }

        return route('store.catalog', ['q' => $this->title]);
    }

    public static function slotPositionLabel(int $slot): string
    {
        return match ($slot) {
            1 => 'Col 1 · Top (Landscape)',
            2 => 'Col 1 · Bottom (Tall)',
            3 => 'Col 2 · Top (Tall)',
            4 => 'Col 2 · Bottom (Dark Stat Card)',
            5 => 'Col 3 · Top (Landscape)',
            6 => 'Col 3 · Bottom (Tall)',
            7 => 'Col 4 · Top (Dark Feature Card)',
            8 => 'Col 4 · Bottom (Landscape)',
            default => 'Slot '.$slot,
        };
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function defaultDefinitions(): array
    {
        return [
            1 => [
                'badge' => 'Signature',
                'title' => 'Sofas',
                'subtitle' => 'Slim CRCA metal frames with plush velvet & bouclé.',
                'cta_label' => 'Explore Sofas',
                'image_path' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=900',
            ],
            2 => [
                'badge' => 'Bespoke Finish',
                'title' => 'Dining Sets',
                'subtitle' => 'Architectural metal dining tables and chairs crafted for everyday gatherings.',
                'cta_label' => 'Shop Dining',
                'image_path' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=900',
            ],
            3 => [
                'badge' => 'Living Spaces',
                'title' => 'Living Room',
                'subtitle' => 'Statement seating and tables built for modern homes.',
                'cta_label' => 'Explore Living',
                'image_path' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=900',
            ],
            4 => [
                'badge' => '10 Yr',
                'title' => 'Metal Beds',
                'subtitle' => 'Silent-joinery CRCA steel bed frames backed by a 10-year structural warranty.',
                'cta_label' => 'Shop Beds',
                'image_path' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&q=80&w=900',
            ],
            5 => [
                'badge' => 'Workspace',
                'title' => 'Office Furniture',
                'subtitle' => 'Executive desks, conference tables and ergonomic seating.',
                'cta_label' => 'Shop Office',
                'image_path' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&q=80&w=900',
            ],
            6 => [
                'badge' => 'Crafted Steel',
                'title' => 'Accent Chairs',
                'subtitle' => 'Sculpted lounge & dining chairs in powder-coated finishes.',
                'cta_label' => 'Explore Chairs',
                'image_path' => 'https://images.unsplash.com/photo-1592078615290-033ee584e267?auto=format&fit=crop&q=80&w=900',
            ],
            7 => [
                'badge' => 'Explore All',
                'title' => 'Crafted for homes, studios & commercial spaces',
                'subtitle' => 'Browse every GODWIN category direct from our factory.',
                'cta_label' => 'Explore All Categories',
                'image_path' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=900',
            ],
            8 => [
                'badge' => 'Weatherproof',
                'title' => 'Outdoor & Tables',
                'subtitle' => '7-tank anti-rust outdoor furniture & center tables.',
                'cta_label' => 'Shop Outdoor',
                'image_path' => 'https://images.unsplash.com/photo-1532372576444-dda954194ad0?auto=format&fit=crop&q=80&w=900',
            ],
        ];
    }

    /**
     * Ensure all 8 slots exist in the database and return them keyed by slot (1..8).
     *
     * @return Collection<int, self>
     */
    public static function ensureSlots(): Collection
    {
        try {
            if (! Schema::hasTable('homepage_bento_tiles')) {
                return self::inMemoryDefaults();
            }

            $existing = self::query()->with('category')->orderBy('slot')->get()->keyBy('slot');
            if ($existing->count() < 8) {
                $categories = Category::query()
                    ->where('status', Category::STATUS_ACTIVE)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get();

                foreach (self::defaultDefinitions() as $slot => $def) {
                    if ($existing->has($slot)) {
                        continue;
                    }

                    $matchedCat = $categories->first(fn (Category $cat) => stripos($cat->name, explode(' ', $def['title'])[0]) !== false);

                    $tile = self::create([
                        'slot' => $slot,
                        'category_id' => $matchedCat?->id,
                        'badge' => $def['badge'],
                        'title' => $def['title'],
                        'subtitle' => $def['subtitle'],
                        'cta_label' => $def['cta_label'],
                        'image_path' => $def['image_path'],
                        'is_active' => true,
                    ]);
                    $tile->load('category');
                    $existing->put($slot, $tile);
                }
            }

            return $existing->sortKeys();
        } catch (Throwable) {
            return self::inMemoryDefaults();
        }
    }

    /**
     * @return Collection<int, self>
     */
    private static function inMemoryDefaults(): Collection
    {
        $collection = collect();
        foreach (self::defaultDefinitions() as $slot => $def) {
            $tile = new self(array_merge($def, ['slot' => $slot, 'is_active' => true]));
            $collection->put($slot, $tile);
        }

        return $collection;
    }
}
