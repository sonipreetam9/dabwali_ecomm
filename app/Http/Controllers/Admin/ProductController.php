<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images']);

        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'LIKE', "%{$term}%")
                  ->orWhere('sku', 'LIKE', "%{$term}%")
                  ->orWhere('packing_label', 'LIKE', "%{$term}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('unit')) {
            $query->where('weight_unit', $request->unit);
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220|unique:products,slug',
            'sku' => 'nullable|string|max:60',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'weight_value' => 'required|numeric|min:0.01',
            'weight_unit' => 'required|in:g,kg,ml,ltr,pcs',
            'packing_label' => 'nullable|string|max:50',
            'mrp_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0|lte:mrp_price',
            'stock_qty' => 'required|integer|min:0',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $cleanWeight = rtrim(rtrim(number_format((float) $validated['weight_value'], 2, '.', ''), '0'), '.');
        $packingLabel = !empty($validated['packing_label'])
            ? trim($validated['packing_label'])
            : $cleanWeight . ' ' . $validated['weight_unit'];

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : $this->uniqueSlug($validated['name'] . '-' . $packingLabel);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->uploadImage($request->file('thumbnail'), 'uploads/products');
        }

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'sku' => $validated['sku'] ?? strtoupper(Str::random(3)) . '-' . rand(100, 999),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'weight_value' => $validated['weight_value'],
            'weight_unit' => $validated['weight_unit'],
            'packing_label' => $packingLabel,
            'mrp_price' => $validated['mrp_price'],
            'sale_price' => $validated['sale_price'],
            'stock_qty' => $validated['stock_qty'],
            'thumbnail' => $thumbnailPath,
            'is_featured' => $request->boolean('is_featured') ? 1 : 0,
            'status' => $request->boolean('status', true) ? 1 : 0,
        ]);

        // Also save thumbnail as first slider image if uploaded
        $sortOrder = 1;
        if ($thumbnailPath) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $thumbnailPath,
                'alt_text' => $product->name . ' (' . $packingLabel . ')',
                'sort_order' => $sortOrder++,
                'is_primary' => 1,
            ]);
        }

        // Upload multiple gallery images for details page slider
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $imgFile) {
                $path = $this->uploadImage($imgFile, 'uploads/products/gallery');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'alt_text' => $product->name,
                    'sort_order' => $sortOrder++,
                    'is_primary' => ($sortOrder === 2 && !$thumbnailPath) ? 1 : 0,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product "' . $product->name . '" (' . $packingLabel . ') added successfully!');
    }

    public function edit(Product $product)
    {
        $product->load('images');
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220|unique:products,slug,' . $product->id,
            'sku' => 'nullable|string|max:60',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'weight_value' => 'required|numeric|min:0.01',
            'weight_unit' => 'required|in:g,kg,ml,ltr,pcs',
            'packing_label' => 'nullable|string|max:50',
            'mrp_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0|lte:mrp_price',
            'stock_qty' => 'required|integer|min:0',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $cleanWeight = rtrim(rtrim(number_format((float) $validated['weight_value'], 2, '.', ''), '0'), '.');
        $packingLabel = !empty($validated['packing_label'])
            ? trim($validated['packing_label'])
            : $cleanWeight . ' ' . $validated['weight_unit'];

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : $this->uniqueSlug($validated['name'] . '-' . $packingLabel, $product->id);

        $thumbnailPath = $product->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $this->deleteLocalFile($product->thumbnail);
            $thumbnailPath = $this->uploadImage($request->file('thumbnail'), 'uploads/products');
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'sku' => $validated['sku'] ?? $product->sku,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'weight_value' => $validated['weight_value'],
            'weight_unit' => $validated['weight_unit'],
            'packing_label' => $packingLabel,
            'mrp_price' => $validated['mrp_price'],
            'sale_price' => $validated['sale_price'],
            'stock_qty' => $validated['stock_qty'],
            'thumbnail' => $thumbnailPath,
            'is_featured' => $request->boolean('is_featured') ? 1 : 0,
            'status' => $request->boolean('status') ? 1 : 0,
        ]);

        // Append newly uploaded gallery images
        if ($request->hasFile('gallery_images')) {
            $nextSort = ((int) $product->images()->max('sort_order')) + 1;
            foreach ($request->file('gallery_images') as $imgFile) {
                $path = $this->uploadImage($imgFile, 'uploads/products/gallery');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'alt_text' => $product->name,
                    'sort_order' => $nextSort++,
                    'is_primary' => 0,
                ]);
            }
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product updated successfully!');
    }

    public function toggleStatus(Product $product)
    {
        $product->status = !$product->status;
        $product->save();

        return back()->with('success', 'Product visibility updated.');
    }

    public function toggleFeatured(Product $product)
    {
        $product->is_featured = !$product->is_featured;
        $product->save();

        return back()->with('success', 'Featured badge updated.');
    }

    public function deleteGalleryImage(ProductImage $image)
    {
        $this->deleteLocalFile($image->image_path);
        $image->delete();

        return back()->with('success', 'Gallery image deleted.');
    }

    public function destroy(Product $product)
    {
        $this->deleteLocalFile($product->thumbnail);

        foreach ($product->images as $img) {
            $this->deleteLocalFile($img->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product and its gallery images deleted.');
    }

    private function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text);
        $slug = $base;
        $i = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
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
