<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

class ModeratorController extends Controller
{
    // GET /api/moderator/listings/pending
    public function pendingListings()
    {
        $listings = Listing::with(['user', 'photos', 'reports'])
                           ->orderByDesc('created_at')
                           ->paginate(15);

        return response()->json($listings);
    }

    // PUT /api/moderator/listings/{id}/validate
    public function validateListing(Listing $listing)
    {
        $listing->update(['status' => 'publiée']);

        return response()->json([
            'message' => 'Annonce validée.',
            'listing' => $listing,
        ]);
    }

    // PUT /api/moderator/listings/{id}/hide
    public function hideListing(Listing $listing)
    {
        $listing->update(['status' => 'archivée']);

        return response()->json([
            'message' => 'Annonce masquée.',
            'listing' => $listing,
        ]);
    }

    // DELETE /api/moderator/listings/{id}
    public function destroyListing(Listing $listing)
    {
        $listing->delete();

        return response()->json(['message' => 'Annonce supprimée.']);
    }

    // PUT /api/moderator/users/{id}/ban
    public function banUser(User $user)
    {
        $user->update(['is_active' => false]);

        return response()->json([
            'message' => 'Utilisateur suspendu.',
            'user'    => $user,
        ]);
    }

    // PUT /api/moderator/users/{id}/unban
    public function unbanUser(User $user)
    {
        $user->update(['is_active' => true]);

        return response()->json([
            'message' => 'Utilisateur réactivé.',
            'user'    => $user,
        ]);
    }
}