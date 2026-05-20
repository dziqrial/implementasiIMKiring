<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with key statistics and recent activity.
     */
    public function index(): View
    {
        $today = Carbon::today();

        // ── Stats ────────────────────────────────────────────────────────────

        $todayOrdersCount = Order::whereDate('created_at', $today)->count();

        $todayRevenue = Order::whereDate('created_at', $today)
            ->whereNotIn('status', [Order::STATUS_CANCELLED])
            ->sum('total');

        $activeOrdersCount = Order::active()->count();

        $totalUsers = User::count();

        // ── Recent Orders ─────────────────────────────────────────────────────

        $recentOrders = Order::with(['user', 'store'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'todayOrdersCount',
            'todayRevenue',
            'activeOrdersCount',
            'totalUsers',
            'recentOrders',
        ));
    }
}
