<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // POST /api/conversations/{id}/messages
    public function store(Request $request, Conversation $conversation)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($conversation->buyer_id !== $user->id &&
            $conversation->seller_id !== $user->id) {
            return response()->json(['error' => 'Accès refusé.'], 403);
        }

        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body'      => $request->body,
        ]);

        // Mettre à jour last_message_at
        $conversation->update(['last_message_at' => now()]);

        return response()->json($message->load('sender'), 201);
    }
}