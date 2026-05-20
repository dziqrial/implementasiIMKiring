<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\BasketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(protected BasketService $basketService)
    {
    }

    /**
     * Display the full menu page with categories and products.
     */
    public function index(): View
    {
        // All categories, each eager-loading only available products
        $categories = Category::ordered()
            ->with([
                'products' => function ($query) {
                    $query->available()->orderBy('sort_order');
                },
            ])
            ->get();

        // Recommended products for the horizontal scroll section (max 6)
        $recommendedProducts = Product::available()
            ->recommended()
            ->with('category')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        // Current basket from session
        $basket = $this->basketService->get();

        return view('menu.index', compact('categories', 'recommendedProducts', 'basket'));
    }

    /**
     * Display a single product detail page.
     */
    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->with(['customizations' => function ($query) {
                $query->orderBy('sort_order');
            }])
            ->firstOrFail();

        // Group customizations by type for the detail/order form
        $customizationGroups = $product->customizations
            ->groupBy('type');

        return view('menu.show', compact('product', 'customizationGroups'));
    }

    /**
     * Add the selected product configuration to the session basket.
     */
    public function addToBasket(Request $request, string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)->available()->firstOrFail();

        $validated = $request->validate([
            'temperature'     => ['required', 'string', 'in:hot,ice'],
            'customizations'  => ['nullable', 'array'],
            'customizations.*.type'      => ['required_with:customizations', 'string'],
            'customizations.*.label'     => ['required_with:customizations', 'string'],
            'customizations.*.price_add' => ['required_with:customizations', 'numeric', 'min:0'],
            'quantity'        => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $customizations = $validated['customizations'] ?? [];
        $quantity       = (int) ($validated['quantity'] ?? 1);

        $unitPrice  = $this->basketService->calculateItemPrice($product, $customizations);
        $totalPrice = $unitPrice * $quantity;

        $itemData = [
            'product_id'     => $product->id,
            'product_name'   => $product->name,
            'product_image'  => $product->image,
            'temperature'    => $validated['temperature'],
            'customizations' => $customizations,
            'unit_price'     => $unitPrice,
            'total_price'    => $totalPrice,
            'quantity'       => $quantity,
        ];

        $this->basketService->addItem($itemData);

        return redirect()->route('order.basket')
            ->with('success', "{$product->name} added to your basket.");
    }
}
