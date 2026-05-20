<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\LoyaltyService;

class OrderObserver
{
    public function __construct(protected LoyaltyService $loyaltyService) {}

    /**
     * Handle the Order "updated" event.
     *
     * When an order transitions to "completed", award the user one bean.
     */
    public function updated(Order $order): void
    {
        if ($order->wasChanged('status') && $order->status === Order::STATUS_COMPLETED) {
            $this->loyaltyService->addBean($order->user);
        }
    }
}
