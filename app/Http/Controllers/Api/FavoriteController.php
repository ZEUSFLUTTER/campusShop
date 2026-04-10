<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // GET /api/favorites
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        return response()->json(
            $user->favorites()->with('photos')->get()
        );
    }

    // POST /api/favorites/{listing_id}
    public function store(Request $request, Listing $listing)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->favorites()->syncWithoutDetaching([$listing->id]);

        return response()->json(['message' => 'Ajouté aux favoris.']);
    }

    // DELETE /api/favorites/{listing_id}
    public function destroy(Request $request, Listing $listing)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->favorites()->detach($listing->id);

        return response()->json(['message' => 'Retiré des favoris.']);
    }
}