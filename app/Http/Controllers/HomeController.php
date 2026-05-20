<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page.
     *
     * Guests see the landing / marketing layout.
     * Authenticated users see their personalised dashboard including
     * an active-order banner when applicable.
     */
    public function index(): View
    {
        // Active promotions carousel (max 5)
        $promotions = Promotion::active()
            ->orderByDesc('start_date')
            ->limit(5)
            ->get();

        // Recommended products preview (max 3)
        $recommendedProducts = Product::available()
            ->recommended()
            ->with('category')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        // Active order banner (only for authenticated users)
        $activeOrder = null;

        if (Auth::check()) {
            $activeOrder = Order::where('user_id', Auth::id())
                ->active()
                ->with('store')
                ->latest()
                ->first();
        }

        return view('home.index', compact('promotions', 'recommendedProducts', 'activeOrder'));
    }
}
