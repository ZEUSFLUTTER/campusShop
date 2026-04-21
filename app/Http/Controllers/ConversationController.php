<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Listing;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConversationController extends Controller
{
    public function index(): Response
    {
        $userId = auth()->id();
        
        $conversations = Conversation::with(['listing', 'buyer', 'seller', 'messages' => function($q) {
                $q->latest()->limit(1);
            }])
            ->where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->orderBy('updated_at', 'desc')
            ->get();

        return Inertia::render('Messages/Index', [
            'conversations' => $conversations,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
        ]);

        $listing = Listing::findOrFail($request->listing_id);
        
        if ($listing->user_id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas vous contacter vous-même.');
        }

        $conversation = Conversation::firstOrCreate([
            'listing_id' => $listing->id,
            'buyer_id' => auth()->id(),
            'seller_id' => $listing->user_id,
        ]);

        return redirect()->route('conversations.show', $conversation->id);
    }

    public function show(Conversation $conversation): Response
    {
        // Check if user is participant
        if ($conversation->buyer_id !== auth()->id() && $conversation->seller_id !== auth()->id()) {
            abort(403);
        }

        $conversation->load(['listing', 'buyer', 'seller', 'messages.sender']);

        return Inertia::render('Messages/Show', [
            'conversation' => $conversation,
        ]);
    }
}
