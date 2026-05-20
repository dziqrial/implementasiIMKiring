<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * List all products with their category, paginated.
     */
    public function index(): View
    {
        $products = Product::with('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the create-product form.
     */
    public function create(): View
    {
        $categories = Category::ordered()->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'    => ['required', 'integer', 'exists:categories,id'],
            'name'           => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'description'    => ['nullable', 'string'],
            'image'          => ['nullable', 'image', 'max:2048'],
            'base_price'     => ['required', 'numeric', 'min:0'],
            'is_available'   => ['boolean'],
            'is_recommended' => ['boolean'],
            'sort_order'     => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'category_id'    => $validated['category_id'],
            'name'           => $validated['name'],
            'slug'           => $validated['slug'] ?? Str::slug($validated['name']),
            'description'    => $validated['description'] ?? null,
            'image'          => $imagePath,
            'base_price'     => $validated['base_price'],
            'is_available'   => $request->boolean('is_available', true),
            'is_recommended' => $request->boolean('is_recommended', false),
            'sort_order'     => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show the edit form for an existing product.
     */
    public function edit(int $id): View
    {
        $product = Product::with(['customizations' => function ($q) {
            $q->orderBy('sort_order');
        }])->findOrFail($id);

        $categories = Category::ordered()->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the given product.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id'    => ['required', 'integer', 'exists:categories,id'],
            'name'           => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', 'unique:products,slug,' . $id],
            'description'    => ['nullable', 'string'],
            'image'          => ['nullable', 'image', 'max:2048'],
            'base_price'     => ['required', 'numeric', 'min:0'],
            'is_available'   => ['boolean'],
            'is_recommended' => ['boolean'],
            'sort_order'     => ['nullable', 'integer', 'min:0'],
        ]);

        $data = [
            'category_id'    => $validated['category_id'],
            'name'           => $validated['name'],
            'slug'           => $validated['slug'] ?? Str::slug($validated['name']),
            'description'    => $validated['description'] ?? null,
            'base_price'     => $validated['base_price'],
            'is_available'   => $request->boolean('is_available', true),
            'is_recommended' => $request->boolean('is_recommended', false),
            'sort_order'     => $validated['sort_order'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            // Remove old image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete the given product.
     */
    public function destroy(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted.');
    }
}
