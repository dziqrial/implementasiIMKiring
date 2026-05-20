<?php

namespace App\Http\Controllers;

use App\Models\InboxMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InboxController extends Controller
{
    /**
     * Display the list of inbox messages for the authenticated user,
     * newest first.
     */
    public function index(): View
    {
        $messages = Auth::user()
            ->inboxMessages()
            ->orderByDesc('created_at')
            ->get();

        return view('inbox.index', compact('messages'));
    }

    /**
     * Display a single inbox message and mark it as read.
     */
    public function show(int $id): View
    {
        /** @var InboxMessage $message */
        $message = Auth::user()
            ->inboxMessages()
            ->findOrFail($id);

        // Mark as read on first open
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('inbox.show', compact('message'));
    }
}
