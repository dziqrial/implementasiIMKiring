<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoyaltyController extends Controller
{
    public function __construct(protected LoyaltyService $loyaltyService) {}

    /**
     * Show the loyalty / rewards page for the authenticated user.
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Get or create the loyalty card
        $loyaltyCard = $this->loyaltyService->getOrCreateCard($user);

        // Total completed orders used as the historical reference count
        $completedOrdersCount = Order::where('user_id', $user->id)
            ->where('status', Order::STATUS_COMPLETED)
            ->count();

        return view('loyalty.index', compact('loyaltyCard', 'completedOrdersCount'));
    }
}
