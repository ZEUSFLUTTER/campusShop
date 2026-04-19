<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Listing;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    // GET /api/conversations
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $conversations = Conversation::where('buyer_id', $user->id)
            ->orWhere('seller_id', $user->id)
            ->with(['listing', 'buyer', 'seller'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function ($conv) {
                $conv->unread_count = $conv->unreadCount();
                return $conv;
            });

        return response()->json($conversations);
    }

    // POST /api/conversations
    public function store(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
        ]);

        /** @var \App\Models\User $user */
        $user    = $request->user();
        $listing = Listing::findOrFail($request->listing_id);

        // Empêcher de s'écrire à soi-même
        if ($listing->user_id === $user->id) {
            return response()->json([
                'error' => 'Vous ne pouvez pas contacter votre propre annonce.'
            ], 422);
        }

        // firstOrCreate garantit l'unicité
        $conversation = Conversation::firstOrCreate([
            'listing_id' => $listing->id,
            'buyer_id'   => $user->id,
            'seller_id'  => $listing->user_id,
        ]);

        return response()->json(
            $conversation->load(['listing', 'buyer', 'seller']),
            201
        );
    }

    // GET /api/conversations/{id}
    public function show(Request $request, Conversation $conversation)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Vérifier que l'user fait partie de la conversation
        if ($conversation->buyer_id !== $user->id &&
            $conversation->seller_id !== $user->id) {
            return response()->json(['error' => 'Accès refusé.'], 403);
        }

        // Marquer les messages comme lus
        $conversation->messages()
                     ->where('sender_id', '!=', $user->id)
                     ->whereNull('read_at')
                     ->update(['read_at' => now()]);

        return response()->json(
            $conversation->load(['listing', 'buyer', 'seller', 'messages.sender'])
        );
    }
}