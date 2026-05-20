<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PromotionController extends Controller
{
    /**
     * List all promotions, newest first.
     */
    public function index(): View
    {
        $promotions = Promotion::orderByDesc('start_date')->paginate(15);

        return view('admin.promotions.index', compact('promotions'));
    }

    /**
     * Show the create-promotion form.
     */
    public function create(): View
    {
        return view('admin.promotions.create');
    }

    /**
     * Store a newly created promotion.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'image'         => ['nullable', 'image', 'max:2048'],
            'store_name'    => ['nullable', 'string', 'max:255'],
            'store_address' => ['nullable', 'string', 'max:500'],
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
            'is_active'     => ['boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('promotions', 'public');
        }

        Promotion::create([
            'title'         => $validated['title'],
            'description'   => $validated['description'] ?? null,
            'image'         => $imagePath,
            'store_name'    => $validated['store_name'] ?? null,
            'store_address' => $validated['store_address'] ?? null,
            'start_date'    => $validated['start_date'],
            'end_date'      => $validated['end_date'],
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promotion created successfully.');
    }

    /**
     * Show the edit form for an existing promotion.
     */
    public function edit(int $id): View
    {
        $promotion = Promotion::findOrFail($id);

        return view('admin.promotions.edit', compact('promotion'));
    }

    /**
     * Update the given promotion.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $promotion = Promotion::findOrFail($id);

        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'image'         => ['nullable', 'image', 'max:2048'],
            'store_name'    => ['nullable', 'string', 'max:255'],
            'store_address' => ['nullable', 'string', 'max:500'],
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
            'is_active'     => ['boolean'],
        ]);

        $data = [
            'title'         => $validated['title'],
            'description'   => $validated['description'] ?? null,
            'store_name'    => $validated['store_name'] ?? null,
            'store_address' => $validated['store_address'] ?? null,
            'start_date'    => $validated['start_date'],
            'end_date'      => $validated['end_date'],
            'is_active'     => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('image')) {
            if ($promotion->image && Storage::disk('public')->exists($promotion->image)) {
                Storage::disk('public')->delete($promotion->image);
            }
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }

        $promotion->update($data);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promotion updated successfully.');
    }

    /**
     * Delete the given promotion.
     */
    public function destroy(int $id): RedirectResponse
    {
        $promotion = Promotion::findOrFail($id);

        if ($promotion->image && Storage::disk('public')->exists($promotion->image)) {
            Storage::disk('public')->delete($promotion->image);
        }

        $promotion->delete();

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Promotion deleted.');
    }
}
