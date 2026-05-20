<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BasketService
{
    protected const SESSION_KEY = 'basket';

    /**
     * Return the current basket from session, or an empty structure.
     */
    public function get(): array
    {
        return Session::get(self::SESSION_KEY, [
            'store_id' => null,
            'items'    => [],
            'total'    => 0,
        ]);
    }

    /**
     * Persist the basket back to session.
     */
    public function save(array $basket): void
    {
        Session::put(self::SESSION_KEY, $basket);
    }

    /**
     * Add a product item to the basket.
     *
     * @param  array  $itemData  {
     *     product_id, product_name, product_image,
     *     temperature, customizations, unit_price, total_price, quantity
     * }
     */
    public function addItem(array $itemData): void
    {
        $basket          = $this->get();
        $basket['items'][] = $itemData;
        $basket['total']   = $this->recalculateTotal($basket['items']);

        $this->save($basket);
    }

    /**
     * Remove an item from the basket by its numeric index.
     */
    public function removeItem(int $index): void
    {
        $basket = $this->get();

        if (isset($basket['items'][$index])) {
            array_splice($basket['items'], $index, 1);
            $basket['total'] = $this->recalculateTotal($basket['items']);
            $this->save($basket);
        }
    }

    /**
     * Set the pick-up store for the basket.
     */
    public function setStore(int $storeId): void
    {
        $basket             = $this->get();
        $basket['store_id'] = $storeId;
        $this->save($basket);
    }

    /**
     * Remove the basket from session entirely.
     */
    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * Return whether the basket has any items.
     */
    public function isEmpty(): bool
    {
        $basket = $this->get();

        return empty($basket['items']);
    }

    /**
     * Return the number of items in the basket.
     */
    public function count(): int
    {
        return count($this->get()['items'] ?? []);
    }

    /**
     * Recalculate the basket total from its items.
     */
    protected function recalculateTotal(array $items): float
    {
        return collect($items)->sum('total_price');
    }

    /**
     * Calculate the total price for a single item given its base product
     * and the chosen customizations.
     *
     * Size customizations set an additive price on top of base_price.
     * All other customization types are summed on top.
     */
    public function calculateItemPrice(Product $product, array $customizations): float
    {
        $base        = (float) $product->base_price;
        $customTotal = 0.0;

        foreach ($customizations as $c) {
            $customTotal += (float) ($c['price_add'] ?? 0);
        }

        return $base + $customTotal;
    }
}
