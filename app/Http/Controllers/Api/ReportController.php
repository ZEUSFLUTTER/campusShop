<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // POST /api/reports
    public function store(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'reason'     => 'required|string|max:500',
        ]);

        /** @var \App\Models\User $user */
        $user    = $request->user();
        $listing = Listing::findOrFail($request->listing_id);

        // Éviter les doublons de signalement
        $exists = $listing->reports()
                          ->where('user_id', $user->id)
                          ->exists();

        if ($exists) {
            return response()->json([
                'error' => 'Vous avez déjà signalé cette annonce.'
            ], 422);
        }

        $report = $listing->reports()->create([
            'user_id' => $user->id,
            'reason'  => $request->reason,
            'status'  => 'pending',
        ]);

        return response()->json($report, 201);
    }
}