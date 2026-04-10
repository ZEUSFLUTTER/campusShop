<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    // GET /api/listings
    public function index(Request $request)
    {
        $query = Listing::active()->with(['user', 'photos']);

        // Filtres
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Tri : populaires d'abord
        $listings = $query->withCount('favoritedBy')
                          ->orderByDesc('views_count')
                          ->orderByDesc('favorited_by_count')
                          ->orderByDesc('created_at')
                          ->paginate(12);

        return response()->json($listings);
    }

    // POST /api/listings
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'type'        => 'required|in:vente,don,échange',
            'price'       => 'nullable|numeric|min:0',
        ]);

        // Détection doublon
        $duplicate = Listing::mine()
            ->where('title', 'like', '%' . $request->title . '%')
            ->where('created_at', '>=', now()->subDay())
            ->first();

        if ($duplicate) {
            return response()->json([
                'warning'     => 'Vous avez déjà une annonce similaire.',
                'duplicate'   => $duplicate,
                'can_proceed' => true,
            ], 200);
        }

        /** @var \App\Models\User $user */
        $user = $request->user();

        $listing = Listing::create([
            'user_id'     => $user->id,
            'title'       => $request->title,
            'description' => $request->description,
            'type'        => $request->type,
            'price'       => $request->price,
            'status'      => 'publiée',
        ]);

        return response()->json($listing->load('photos'), 201);
    }

    // GET /api/listings/{id}
    public function show(Listing $listing)
    {
        // Incrémenter les vues
        $listing->increment('views_count');

        return response()->json(
            $listing->load(['user', 'photos', 'favoritedBy'])
        );
    }

    // PUT /api/listings/{id}
    public function update(Request $request, Listing $listing)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($listing->user_id !== $user->id) {
            return response()->json([
                'error' => 'Action non autorisée.'
            ], 403);
        }

        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'type'        => 'sometimes|in:vente,don,échange',
            'price'       => 'nullable|numeric|min:0',
        ]);

        $listing->update($request->only([
            'title', 'description', 'type', 'price'
        ]));

        return response()->json($listing->load('photos'));
    }

    // PATCH /api/listings/{id}/status
    public function updateStatus(Request $request, Listing $listing)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($listing->user_id !== $user->id) {
            return response()->json([
                'error' => 'Action non autorisée.'
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:publiée,réservée,vendue,archivée',
        ]);

        $listing->update(['status' => $request->status]);

        return response()->json($listing);
    }

    // DELETE /api/listings/{id}
    public function destroy(Request $request, Listing $listing)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($listing->user_id !== $user->id) {
            return response()->json([
                'error' => 'Action non autorisée.'
            ], 403);
        }

        $listing->delete();

        return response()->json([
            'message' => 'Annonce supprimée.'
        ]);
    }
}