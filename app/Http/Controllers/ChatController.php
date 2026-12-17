<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function customerIndex(): View
    {
        $conversations = Conversation::with(['seller', 'messages'])
            ->where('customer_id', Auth::id())
            ->orderByDesc('last_message_at')
            ->paginate(15);

        $isSeller = false;

        return view('chat.index', compact('conversations', 'isSeller'));
    }

    public function sellerIndex(): View
    {
        $conversations = Conversation::with(['customer', 'messages'])
            ->where('seller_id', Auth::id())
            ->orderByDesc('last_message_at')
            ->paginate(15);

        $isSeller = true;

        return view('chat.index', compact('conversations', 'isSeller'));
    }

    public function open($sellerId): RedirectResponse
    {
        $seller = User::where('id', $sellerId)
            ->where('reseller_status', 'approved')
            ->firstOrFail();

        abort_if(Auth::id() === $seller->id, 403);

        $conversation = Conversation::firstOrCreate([
            'customer_id' => Auth::id(),
            'seller_id' => $seller->id,
        ]);

        return redirect()->route('chat.show', $conversation->id);
    }

    public function show($id): View
    {
        $conversation = Conversation::with([
            'customer',
            'seller',
            'messages.sender'
        ])->findOrFail($id);

        abort_unless(
            in_array(Auth::id(), [
                $conversation->customer_id,
                $conversation->seller_id
            ]),
            403
        );

        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', compact('conversation'));
    }

    public function send(Request $request, $id): RedirectResponse
    {
        $conversation = Conversation::findOrFail($id);

        abort_unless(
            in_array(Auth::id(), [
                $conversation->customer_id,
                $conversation->seller_id
            ]),
            403
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return redirect()->route('chat.show', $conversation->id);
    }
}