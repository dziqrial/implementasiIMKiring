<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Store;
use App\Services\BasketService;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected BasketService $basketService,
        protected OrderService $orderService,
    ) {}

    /**
     * Entry point: redirect to basket if items exist, otherwise to menu.
     */
    public function index(): RedirectResponse
    {
        if (! $this->basketService->isEmpty()) {
            return redirect()->route('order.basket');
        }

        return redirect()->route('menu.index');
    }

    /**
     * Show the pick-up store selection page.
     */
    public function selectStore(): View
    {
        $stores = Store::where('is_active', true)->orderBy('name')->get();

        $storesJson = $stores->map(fn (Store $store) => [
            'id'         => $store->id,
            'name'       => $store->name,
            'address'    => $store->address,
            'city'       => $store->city,
            'latitude'   => (float) $store->latitude,
            'longitude'  => (float) $store->longitude,
            'open_time'  => $store->open_time,
            'close_time' => $store->close_time,
            'is_active'  => $store->is_active,
            'phone'      => $store->phone,
        ])->toJson();

        return view('order.store', compact('stores', 'storesJson'));
    }

    /**
     * Persist the chosen store to the basket session.
     */
    public function setStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'integer', 'exists:stores,id'],
        ]);

        $this->basketService->setStore((int) $validated['store_id']);

        return redirect()->route('order.basket');
    }

    /**
     * Show the basket / review-order page.
     */
    public function basket(): View|RedirectResponse
    {
        $basket = $this->basketService->get();

        if (empty($basket['items'])) {
            return redirect()->route('menu.index')
                ->with('info', 'Your basket is empty. Add items from the menu first.');
        }

        $store = $basket['store_id']
            ? Store::find($basket['store_id'])
            : null;

        $paymentMethods = Auth::check()
            ? Auth::user()->paymentMethods()->orderByDesc('is_default')->get()
            : collect();

        return view('order.basket', compact('basket', 'store', 'paymentMethods'));
    }

    /**
     * Remove a single item from the basket by its index.
     */
    public function removeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'index' => ['required', 'integer', 'min:0'],
        ]);

        $this->basketService->removeItem((int) $validated['index']);

        return redirect()->route('order.basket')
            ->with('success', 'Item removed from basket.');
    }

    /**
     * Show a confirmation / summary page before final placement (optional step).
     */
    public function checkout(): View|RedirectResponse
    {
        $basket = $this->basketService->get();

        if (empty($basket['items'])) {
            return redirect()->route('menu.index')
                ->with('info', 'Your basket is empty.');
        }

        return view('order.checkout', compact('basket'));
    }

    /**
     * Validate input, create the order via OrderService, clear basket.
     */
    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method_id' => ['nullable', 'integer', 'exists:payment_methods,id'],
            'pickup_time'       => ['nullable', 'date'],
            'comment'           => ['nullable', 'string', 'max:500'],
        ]);

        $basket = $this->basketService->get();

        if (empty($basket['items'])) {
            return redirect()->route('menu.index')
                ->with('error', 'Your basket is empty.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $order = $this->orderService->createOrder($user, $basket, $validated);

        $this->basketService->clear();

        return redirect()->route('order.confirmation', $order->id);
    }

    /**
     * Order received confirmation page.
     */
    public function confirmation(int $id): View
    {
        $order = Order::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('order.confirmation', compact('order'));
    }

    /**
     * Live order status tracking page.
     */
    public function status(int $id): View
    {
        $order = Order::where('user_id', Auth::id())
            ->with(['items.customizations', 'store'])
            ->findOrFail($id);

        return view('order.status', compact('order'));
    }

    /**
     * JSON endpoint polled every 10 s for status updates.
     */
    public function apiStatus(int $id): JsonResponse
    {
        $order = Order::where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'status'     => $order->status,
            'updated_at' => $order->updated_at->toIso8601String(),
        ]);
    }
}
