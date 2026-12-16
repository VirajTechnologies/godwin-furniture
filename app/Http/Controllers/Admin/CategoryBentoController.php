<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HomepageBentoTile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryBentoController extends Controller
{
    public function index(): View
    {
        $tiles = HomepageBentoTile::ensureSlots();

        return view('admin.category-bento.index', [
            'tiles' => $tiles,
        ]);
    }

    public function edit(HomepageBentoTile $tile): View
    {
        $categories = Category::query()
            ->with('parent')
            ->where('status', Category::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        return view('admin.category-bento.edit', [
            'tile' => $tile,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, HomepageBentoTile $tile): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'badge' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'cta_label' => ['nullable', 'string', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $tile->image_path;

        if ($request->hasFile('image')) {
            $this->deleteLocalFile($imagePath);
            $file = $request->file('image');
            $dir = public_path('uploads/bento');
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'bento_slot'.$tile->slot.'_'.now()->format('YmdHis').'_'.Str::random(5).'.'.$ext;
            $file->move($dir, $filename);
            $imagePath = 'uploads/bento/'.$filename;
        } elseif (! empty($validated['image_url'])) {
            $this->deleteLocalFile($imagePath);
            $imagePath = $validated['image_url'];
        }

        $tile->update([
            'category_id' => $validated['category_id'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'cta_label' => $validated['cta_label'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.category-bento.index')
            ->with('success', 'Bento grid slot #'.$tile->slot.' updated.');
    }

    private function deleteLocalFile(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $full = public_path(ltrim($path, '/'));
        if (File::exists($full)) {
            File::delete($full);
        }
    }
}
