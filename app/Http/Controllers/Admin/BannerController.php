<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order', 'asc')->latest()->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        $nextOrder = ((int) Banner::max('sort_order')) + 1;
        return view('admin.banners.create', compact('nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'badge_text' => 'nullable|string|max:120',
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:80',
            'button_link' => 'nullable|string|max:255',
            'secondary_button_text' => 'nullable|string|max:80',
            'secondary_button_link' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'bg_theme' => 'required|in:green,amber,earth,dark',
            'sort_order' => 'required|integer|min:1',
        ]);

        $imagePath = $this->uploadImage($request->file('image'), 'uploads/banners');

        Banner::create([
            'badge_text' => $validated['badge_text'] ?? null,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? 'Shop Now',
            'button_link' => $validated['button_link'] ?? '/products',
            'secondary_button_text' => $validated['secondary_button_text'] ?? null,
            'secondary_button_link' => $validated['secondary_button_link'] ?? null,
            'image' => $imagePath,
            'bg_theme' => $validated['bg_theme'],
            'sort_order' => $validated['sort_order'],
            'status' => $request->boolean('status', true) ? 1 : 0,
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Home banner created successfully!');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'badge_text' => 'nullable|string|max:120',
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:80',
            'button_link' => 'nullable|string|max:255',
            'secondary_button_text' => 'nullable|string|max:80',
            'secondary_button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'bg_theme' => 'required|in:green,amber,earth,dark',
            'sort_order' => 'required|integer|min:1',
        ]);

        $imagePath = $banner->image;
        if ($request->hasFile('image')) {
            $this->deleteLocalFile($banner->image);
            $imagePath = $this->uploadImage($request->file('image'), 'uploads/banners');
        }

        $banner->update([
            'badge_text' => $validated['badge_text'] ?? null,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_link' => $validated['button_link'] ?? null,
            'secondary_button_text' => $validated['secondary_button_text'] ?? null,
            'secondary_button_link' => $validated['secondary_button_link'] ?? null,
            'image' => $imagePath,
            'bg_theme' => $validated['bg_theme'],
            'sort_order' => $validated['sort_order'],
            'status' => $request->boolean('status') ? 1 : 0,
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Home banner updated successfully!');
    }

    public function toggleStatus(Banner $banner)
    {
        $banner->status = !$banner->status;
        $banner->save();

        return back()->with('success', 'Banner visibility updated.');
    }

    public function destroy(Banner $banner)
    {
        $this->deleteLocalFile($banner->image);
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner deleted successfully.');
    }

    private function uploadImage($file, string $folder): string
    {
        $destPath = public_path($folder);
        if (!File::isDirectory($destPath)) {
            File::makeDirectory($destPath, 0755, true);
        }

        $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($destPath, $fileName);

        return $folder . '/' . $fileName;
    }

    private function deleteLocalFile(?string $path): void
    {
        if ($path && !Str::startsWith($path, ['http://', 'https://'])) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
