<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $query = Listing::with(['user', 'photos'])
            ->where('status', \App\Enums\ListingStatus::PUBLIE);

        // Filter by school - ALWAYS filter by school for authenticated users
        if (auth()->check()) {
            $userSchool = auth()->user()->school;
            
            // If user has no school, show no listings (security measure)
            if (empty($userSchool)) {
                $query->whereRaw('1 = 0'); // No results
            } else {
                // Only show listings from same school
                $query->whereHas('user', function($q) use ($userSchool) {
                    $q->where('school', $userSchool);
                });
            }
        } else {
            // If not authenticated, show no listings
            $query->whereRaw('1 = 0');
        }

        // Filter by text search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by filiere (category)
        if ($request->filled('filiere')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('filiere', $request->filiere);
            });
        }

        return Inertia::render('Listings/Index', [
            'listings' => $query->latest()->paginate(12)->withQueryString(),
            'filters' => $request->only(['search', 'type', 'filiere']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Listings/Create', [
            'types' => \App\Enums\ListingType::cases(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:10|max:120',
            'description' => 'required|string|min:20',
            'type' => 'required|string|in:vente,don,echange',
            'price' => 'nullable|numeric|min:0',
            'photos' => 'required|array|min:1|max:3',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:1024',
        ]);

        // Duplicate Detection (Similarity > 80% via pg_trgm)
        $duplicate = \Illuminate\Support\Facades\DB::table('listings')
            ->where('user_id', auth()->id())
            ->where('status', \App\Enums\ListingStatus::PUBLIE)
            ->whereRaw("similarity(title, ?) > 0.8", [$validated['title']])
            ->first();

        if ($duplicate && !$request->has('ignore_duplicate')) {
            return back()->withErrors([
                'title' => 'Une annonce très similaire existe déjà dans votre catalogue. Souhaitez-vous vraiment la publier ?',
            ])->withInput();
        }

        $listing = Listing::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'type' => $validated['type'],
            'status' => \App\Enums\ListingStatus::EN_ATTENTE,
        ]);

        // Handle Photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $file) {
                $path = $file->store('listings/' . $listing->id, 'public');
                
                $listing->photos()->create([
                    'path' => '/storage/' . $path,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('listings.index')->with('success', 'Votre annonce est en attente de modération.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Listing $listing): Response
    {
        $listing->load(['user', 'photos']);
        
        // Increment views (simple way)
        $listing->increment('views_count');

        return Inertia::render('Listings/Show', [
            'listing' => $listing,
        ]);
    }

    /**
     * Display a listing of the user's own resources.
     */
    public function myListings(): Response
    {
        $listings = Listing::with(['photos'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return Inertia::render('Listings/MyListings', [
            'listings' => $listings,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Listing $listing): Response
    {
        $this->authorizeListing($listing);

        return Inertia::render('Listings/Edit', [
            'listing' => $listing->load('photos'),
            'types' => \App\Enums\ListingType::cases(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Listing $listing)
    {
        $this->authorizeListing($listing);

        $validated = $request->validate([
            'title' => 'required|string|min:10|max:120',
            'description' => 'required|string|min:20',
            'type' => 'required|string',
            'price' => 'nullable|numeric|min:0',
        ]);

        $listing->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'type' => $validated['type'],
            // If edited, we might want to reset status to pending for re-moderation
            'status' => \App\Enums\ListingStatus::EN_ATTENTE,
        ]);

        return redirect()->route('listings.my')->with('success', 'Annonce mise à jour et envoyée en modération.');
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:publie,reserve,vendu',
        ]);

        // Check if user is owner or moderator
        if ($listing->user_id !== auth()->id() && auth()->user()->role !== \App\Enums\UserRole::MODERATEUR) {
            abort(403);
        }

        $listing->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Statut de l\'annonce mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Listing $listing)
    {
        $this->authorizeListing($listing);

        $listing->delete();

        return redirect()->route('listings.my')->with('success', 'Annonce supprimée.');
    }

    protected function authorizeListing(Listing $listing)
    {
        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
