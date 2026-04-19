<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListingPhotoController extends Controller
{
    // POST /api/listings/{id}/photos
    public function store(Request $request, Listing $listing)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($listing->user_id !== $user->id) {
            return response()->json(['error' => 'Action non autorisée.'], 403);
        }

        if ($listing->photos()->count() >= 3) {
            return response()->json([
                'error' => 'Maximum 3 photos autorisées par annonce.'
            ], 422);
        }

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        $path = $request->file('photo')->store('listings', 'public');

        $photo = $listing->photos()->create([
            'path'  => $path,
            'order' => $listing->photos()->count() + 1,
        ]);

        return response()->json($photo, 201);
    }

    // DELETE /api/photos/{id}
    public function destroy(Request $request, ListingPhoto $photo)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($photo->listing->user_id !== $user->id) {
            return response()->json(['error' => 'Action non autorisée.'], 403);
        }

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return response()->json(['message' => 'Photo supprimée.']);
    }
}