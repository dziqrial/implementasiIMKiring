<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * Display the store map and list page.
     *
     * Stores are also passed as a JSON-encoded string so that Leaflet.js
     * can consume them without an additional API call.
     */
    public function index(): View
    {
        $stores = Store::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Build a JSON-safe array for Leaflet (avoid passing full Eloquent
        // objects with potential circular references into a <script> tag).
        $storesJson = $stores->map(fn (Store $store) => [
            'id'        => $store->id,
            'name'      => $store->name,
            'address'   => $store->address,
            'city'      => $store->city,
            'latitude'  => (float) $store->latitude,
            'longitude' => (float) $store->longitude,
            'open_time' => $store->open_time,
            'close_time'=> $store->close_time,
            'is_active' => $store->is_active,
            'phone'     => $store->phone,
        ])->toJson();

        return view('stores.index', compact('stores', 'storesJson'));
    }

    /**
     * Display a single store detail page.
     */
    public function show(int $id): View
    {
        $store = Store::findOrFail($id);

        return view('stores.show', compact('store'));
    }
}
