<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FavoriteController extends Controller
{
    public function index(): Response
    {
        $favorites = auth()->user()->favorites()
            ->with(['user', 'photos'])
            ->latest()
            ->get();

        return Inertia::render('Listings/Favorites', [
            'listings' => $favorites,
        ]);
    }

    public function toggle(Listing $listing)
    {
        $user = auth()->user();
        
        if ($user->favorites()->where('listing_id', $listing->id)->exists()) {
            $user->favorites()->detach($listing->id);
            $status = 'removed';
        } else {
            $user->favorites()->attach($listing->id);
            $status = 'added';
        }

        return back()->with('favorite_status', $status);
    }
}
