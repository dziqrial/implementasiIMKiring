<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * List all stores.
     */
    public function index(): View
    {
        $stores = Store::orderBy('name')->get();

        return view('admin.stores.index', compact('stores'));
    }

    /**
     * Show the create-store form.
     */
    public function create(): View
    {
        return view('admin.stores.create');
    }

    /**
     * Store a newly created store.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'address'    => ['required', 'string', 'max:500'],
            'city'       => ['required', 'string', 'max:255'],
            'latitude'   => ['required', 'numeric', 'between:-90,90'],
            'longitude'  => ['required', 'numeric', 'between:-180,180'],
            'open_time'  => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i'],
            'is_active'  => ['boolean'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'image'      => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('stores', 'public');
        }

        Store::create([
            'name'       => $validated['name'],
            'address'    => $validated['address'],
            'city'       => $validated['city'],
            'latitude'   => $validated['latitude'],
            'longitude'  => $validated['longitude'],
            'open_time'  => $validated['open_time'],
            'close_time' => $validated['close_time'],
            'is_active'  => $request->boolean('is_active', true),
            'phone'      => $validated['phone'] ?? null,
            'image'      => $imagePath,
        ]);

        return redirect()->route('admin.stores.index')
            ->with('success', 'Store created successfully.');
    }

    /**
     * Show the edit form for an existing store.
     */
    public function edit(int $id): View
    {
        $store = Store::findOrFail($id);

        return view('admin.stores.edit', compact('store'));
    }

    /**
     * Update the given store.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $store = Store::findOrFail($id);

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'address'    => ['required', 'string', 'max:500'],
            'city'       => ['required', 'string', 'max:255'],
            'latitude'   => ['required', 'numeric', 'between:-90,90'],
            'longitude'  => ['required', 'numeric', 'between:-180,180'],
            'open_time'  => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i'],
            'is_active'  => ['boolean'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'image'      => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'name'       => $validated['name'],
            'address'    => $validated['address'],
            'city'       => $validated['city'],
            'latitude'   => $validated['latitude'],
            'longitude'  => $validated['longitude'],
            'open_time'  => $validated['open_time'],
            'close_time' => $validated['close_time'],
            'is_active'  => $request->boolean('is_active', true),
            'phone'      => $validated['phone'] ?? null,
        ];

        if ($request->hasFile('image')) {
            if ($store->image && Storage::disk('public')->exists($store->image)) {
                Storage::disk('public')->delete($store->image);
            }
            $data['image'] = $request->file('image')->store('stores', 'public');
        }

        $store->update($data);

        return redirect()->route('admin.stores.index')
            ->with('success', 'Store updated successfully.');
    }

    /**
     * Delete the given store.
     */
    public function destroy(int $id): RedirectResponse
    {
        $store = Store::findOrFail($id);

        if ($store->image && Storage::disk('public')->exists($store->image)) {
            Storage::disk('public')->delete($store->image);
        }

        $store->delete();

        return redirect()->route('admin.stores.index')
            ->with('success', 'Store deleted.');
    }
}
