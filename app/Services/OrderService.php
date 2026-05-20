<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemCustomization;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create a new order from the session basket data.
     *
     * @param  User   $user
     * @param  array  $basket        Session basket: {store_id, items, total}
     * @param  array  $extraData     {payment_method_id, pickup_time, comment}
     * @return Order
     */
    public function createOrder(User $user, array $basket, array $extraData): Order
    {
        return DB::transaction(function () use ($user, $basket, $extraData) {
            $subtotal = (float) ($basket['total'] ?? 0);
            $discount = 0.0;
            $total    = $subtotal - $discount;

            $order = Order::create([
                'order_number'      => $this->generateOrderNumber($basket['store_id']),
                'user_id'           => $user->id,
                'store_id'          => $basket['store_id'],
                'payment_method_id' => $extraData['payment_method_id'] ?? null,
                'status'            => Order::STATUS_RECEIVED,
                'pickup_time'       => $extraData['pickup_time'] ?? null,
                'subtotal'          => $subtotal,
                'discount'          => $discount,
                'total'             => $total,
                'comment'           => $extraData['comment'] ?? null,
            ]);

            foreach ($basket['items'] as $itemData) {
                $orderItem = OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $itemData['product_id'],
                    'product_name'  => $itemData['product_name'],
                    'product_image' => $itemData['product_image'] ?? null,
                    'quantity'      => $itemData['quantity'] ?? 1,
                    'unit_price'    => $itemData['unit_price'],
                    'total_price'   => $itemData['total_price'],
                ]);

                foreach ($itemData['customizations'] ?? [] as $customization) {
                    OrderItemCustomization::create([
                        'order_item_id' => $orderItem->id,
                        'type'          => $customization['type'],
                        'label'         => $customization['label'],
                        'price_add'     => $customization['price_add'] ?? 0,
                    ]);
                }
            }

            return $order;
        });
    }

    /**
     * Generate a unique order number in the format #NNN (3-digit per-store
     * counter that resets daily).
     *
     * Falls back to a timestamp-based suffix if the daily count exceeds 999.
     */
    public function generateOrderNumber(int $storeId): string
    {
        $today = Carbon::today()->toDateString();

        $count = Order::where('store_id', $storeId)
            ->whereDate('created_at', $today)
            ->count();

        $sequence = $count + 1;

        if ($sequence > 999) {
            // Fallback: use timestamp millis to remain unique
            $sequence = (int) (microtime(true) * 1000) % 10000;
        }

        return '#' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }
}
