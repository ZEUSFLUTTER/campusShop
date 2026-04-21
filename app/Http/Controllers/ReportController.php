<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $request->validate([
            'reason' => 'required|string|min:10|max:500',
        ]);

        if ($listing->user_id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas signaler votre propre annonce.');
        }

        Report::create([
            'listing_id' => $listing->id,
            'reporter_id' => auth()->id(),
            'reason' => $request->reason,
            'status' => \App\Enums\ReportStatus::OUVERT,
        ]);

        return back()->with('success', 'Merci. Le signalement a été envoyé aux modérateurs.');
    }
}
