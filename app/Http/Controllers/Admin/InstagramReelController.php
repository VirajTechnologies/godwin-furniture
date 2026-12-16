<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstagramReel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InstagramReelController extends Controller
{
    public function index(): View
    {
        $reels = InstagramReel::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.instagram-reels.index', [
            'reels' => $reels,
        ]);
    }

    public function create(): View
    {
        return view('admin.instagram-reels.form', [
            'reel' => new InstagramReel(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReel($request);

        $reelUrl = trim((string) ($validated['reel_url'] ?? ''));
        $shortcode = InstagramReel::extractShortcode($reelUrl);

        $thumbnailPath = $this->storeUpload($request, 'thumbnail', 'thumb');
        $videoPath = $this->storeUpload($request, 'video', 'video');

        if ($reelUrl === '' && $videoPath === null) {
            return back()
                ->withInput()
                ->withErrors(['reel_url' => 'Provide either an Instagram Reel URL or upload an MP4/WebM video file.']);
        }

        InstagramReel::create([
            'caption' => $validated['caption'],
            'reel_url' => $reelUrl !== '' ? $reelUrl : null,
            'shortcode' => $shortcode,
            'thumbnail_path' => $thumbnailPath,
            'video_path' => $videoPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.instagram-reels.index')
            ->with('success', 'Instagram reel added.');
    }

    public function edit(InstagramReel $instagram_reel): View
    {
        return view('admin.instagram-reels.form', [
            'reel' => $instagram_reel,
        ]);
    }

    public function update(Request $request, InstagramReel $instagram_reel): RedirectResponse
    {
        $validated = $this->validateReel($request);

        $reelUrl = trim((string) ($validated['reel_url'] ?? ''));
        $shortcode = InstagramReel::extractShortcode($reelUrl);

        $thumbnailPath = $instagram_reel->thumbnail_path;
        if ($request->boolean('remove_thumbnail')) {
            $this->deletePublicFile($thumbnailPath);
            $thumbnailPath = null;
        }
        if ($request->hasFile('thumbnail')) {
            $this->deletePublicFile($thumbnailPath);
            $thumbnailPath = $this->storeUpload($request, 'thumbnail', 'thumb');
        }

        $videoPath = $instagram_reel->video_path;
        if ($request->boolean('remove_video')) {
            $this->deletePublicFile($videoPath);
            $videoPath = null;
        }
        if ($request->hasFile('video')) {
            $this->deletePublicFile($videoPath);
            $videoPath = $this->storeUpload($request, 'video', 'video');
        }

        if ($reelUrl === '' && $videoPath === null) {
            return back()
                ->withInput()
                ->withErrors(['reel_url' => 'Provide either an Instagram Reel URL or upload an MP4/WebM video file.']);
        }

        $instagram_reel->update([
            'caption' => $validated['caption'],
            'reel_url' => $reelUrl !== '' ? $reelUrl : null,
            'shortcode' => $shortcode,
            'thumbnail_path' => $thumbnailPath,
            'video_path' => $videoPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.instagram-reels.index')
            ->with('success', 'Instagram reel updated.');
    }

    public function updateStatus(InstagramReel $instagram_reel): RedirectResponse
    {
        $instagram_reel->update([
            'is_active' => ! $instagram_reel->is_active,
        ]);

        return redirect()
            ->route('admin.instagram-reels.index')
            ->with('success', 'Reel status updated.');
    }

    public function destroy(InstagramReel $instagram_reel): RedirectResponse
    {
        $this->deletePublicFile($instagram_reel->thumbnail_path);
        $this->deletePublicFile($instagram_reel->video_path);
        $instagram_reel->delete();

        return redirect()
            ->route('admin.instagram-reels.index')
            ->with('success', 'Instagram reel deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateReel(Request $request): array
    {
        return $request->validate([
            'caption' => ['required', 'string', 'max:255'],
            'reel_url' => ['nullable', 'url', 'max:500'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:51200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function storeUpload(Request $request, string $field, string $prefix): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $dir = public_path('uploads/reels');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $name = $prefix.'_'.now()->format('YmdHis').'_'.Str::random(6).'.'.$ext;
        $file->move($dir, $name);

        return 'uploads/reels/'.$name;
    }

    private function deletePublicFile(?string $relativePath): void
    {
        if (! $relativePath || str_starts_with($relativePath, 'http://') || str_starts_with($relativePath, 'https://')) {
            return;
        }

        $fullPath = public_path(ltrim($relativePath, '/'));
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
