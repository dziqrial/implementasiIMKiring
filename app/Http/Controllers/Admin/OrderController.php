<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * All valid order statuses for the update-status dropdown.
     */
    protected const STATUSES = [
        Order::STATUS_RECEIVED,
        Order::STATUS_MAKING,
        Order::STATUS_READY,
        Order::STATUS_COMPLETED,
        Order::STATUS_CANCELLED,
    ];

    /**
     * List all orders with optional status filter, paginated.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'store'])->latest();

        if ($request->filled('status') && in_array($request->status, self::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        $orders   = $query->paginate(20)->withQueryString();
        $statuses = self::STATUSES;

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    /**
     * Show the full detail of a single order.
     */
    public function show(int $id): View
    {
        $order = Order::with(['items.customizations', 'user', 'store', 'paymentMethod'])
            ->findOrFail($id);

        $statuses = self::STATUSES;

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    /**
     * Update the status of the given order.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', self::STATUSES)],
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $validated['status']]);

        return redirect()->back()
            ->with('success', "Order {$order->order_number} status updated to {$validated['status']}.");
    }
}
