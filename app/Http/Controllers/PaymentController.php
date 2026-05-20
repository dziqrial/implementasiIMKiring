<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * List all saved payment methods for the authenticated user.
     */
    public function index(): View
    {
        $paymentMethods = Auth::user()
            ->paymentMethods()
            ->orderByDesc('is_default')
            ->orderBy('created_at')
            ->get();

        return view('payment.index', compact('paymentMethods'));
    }

    /**
     * Show the "add new card / payment method" form.
     */
    public function add(): View
    {
        return view('payment.add');
    }

    /**
     * Store a new payment method for the authenticated user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type'              => ['required', 'string', 'in:visa,mastercard,promptpay,truemoney'],
            'card_number_last4' => ['nullable', 'string', 'max:4'],
            'card_holder'       => ['nullable', 'string', 'max:255'],
            'card_expiry'       => ['nullable', 'string', 'max:5'],   // MM/YY
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // First payment method is automatically set as default
        $isDefault = $user->paymentMethods()->count() === 0;

        $user->paymentMethods()->create([
            'type'              => $validated['type'],
            'card_number_last4' => $validated['card_number_last4'] ?? null,
            'card_holder'       => $validated['card_holder'] ?? null,
            'card_expiry'       => $validated['card_expiry'] ?? null,
            'is_default'        => $isDefault,
        ]);

        return redirect()->route('payment.index')
            ->with('success', 'Payment method added successfully.');
    }

    /**
     * Delete a payment method belonging to the authenticated user.
     */
    public function destroy(int $id): RedirectResponse
    {
        $paymentMethod = Auth::user()
            ->paymentMethods()
            ->findOrFail($id);

        $paymentMethod->delete();

        return redirect()->route('payment.index')
            ->with('success', 'Payment method removed.');
    }
}
