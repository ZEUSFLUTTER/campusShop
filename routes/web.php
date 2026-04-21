<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    // Redirect moderators to moderation dashboard
    if (auth()->user()->isModerator()) {
        return redirect()->route('moderation.dashboard');
    }
    
    return Inertia::render('Dashboard', [
        'stats' => [
            'listings_count' => \App\Models\Listing::where('user_id', auth()->id())->count(),
            'favorites_count' => auth()->user()->favorites()->count(),
            'messages_count' => \App\Models\Message::whereHas('conversation', function($q) {
                $q->where('buyer_id', auth()->id())->orWhere('seller_id', auth()->id());
            })->where('sender_id', '!=', auth()->id())->whereNull('read_at')->count(),
        ]
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

// Listings Feed
Route::get('/listings', [\App\Http\Controllers\ListingController::class, 'index'])->name('listings.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/preferences', [\App\Http\Controllers\PreferencesController::class, 'edit'])->name('preferences.edit');
    Route::post('/preferences', [\App\Http\Controllers\PreferencesController::class, 'update'])->name('preferences.update');

    // Listings Management
    Route::get('/listings/create', [\App\Http\Controllers\ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [\App\Http\Controllers\ListingController::class, 'store'])->name('listings.store');
    Route::get('/my-listings', [\App\Http\Controllers\ListingController::class, 'myListings'])->name('listings.my');
    Route::get('/listings/{listing}/edit', [\App\Http\Controllers\ListingController::class, 'edit'])->name('listings.edit');
    Route::patch('/listings/{listing}', [\App\Http\Controllers\ListingController::class, 'update'])->name('listings.update');
    Route::patch('/listings/{listing}/status', [\App\Http\Controllers\ListingController::class, 'updateStatus'])->name('listings.status');
    Route::delete('/listings/{listing}', [\App\Http\Controllers\ListingController::class, 'destroy'])->name('listings.destroy');


    // Favorites
    Route::get('/favorites', [\App\Http\Controllers\FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/listings/{listing}/favorite', [\App\Http\Controllers\FavoriteController::class, 'toggle'])->name('listings.favorite');

    Route::get('/messages', [\App\Http\Controllers\ConversationController::class, 'index'])->name('conversations.index');
    Route::post('/messages', [\App\Http\Controllers\ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/messages/{conversation}', [\App\Http\Controllers\ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/messages/{conversation}', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');

    // Reports
    Route::post('/listings/{listing}/report', [\App\Http\Controllers\ReportController::class, 'store'])->name('listings.report');

    // Moderation
    Route::middleware('moderator')->prefix('moderation')->name('moderation.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ModerationController::class, 'dashboard'])->name('dashboard');
        Route::get('/listings', [\App\Http\Controllers\ModerationController::class, 'listingsPage'])->name('listings');
        Route::get('/users', [\App\Http\Controllers\ModerationController::class, 'usersPage'])->name('users');
        Route::get('/students', [\App\Http\Controllers\ModerationController::class, 'studentsPage'])->name('students');
        Route::post('/students', [\App\Http\Controllers\ModerationController::class, 'storeStudent'])->name('students.store');
        Route::get('/reports', [\App\Http\Controllers\ModerationController::class, 'reportsPage'])->name('reports');
        Route::get('/settings', [\App\Http\Controllers\ModerationController::class, 'settingsPage'])->name('settings');
        
        // Actions
        Route::post('/listings/{listing}/approve', [\App\Http\Controllers\ModerationController::class, 'approveListing'])->name('listings.approve');
        Route::post('/listings/{listing}/reject', [\App\Http\Controllers\ModerationController::class, 'rejectListing'])->name('listings.reject');
        Route::post('/listings/{listing}/suspend', [\App\Http\Controllers\ModerationController::class, 'suspendListing'])->name('listings.suspend');
        Route::delete('/listings/{listing}/delete', [\App\Http\Controllers\ModerationController::class, 'deleteListing'])->name('listings.delete');
        
        Route::post('/reports/{report}/resolve', [\App\Http\Controllers\ModerationController::class, 'resolveReport'])->name('reports.resolve');
        Route::delete('/reports/{report}/delete', [\App\Http\Controllers\ModerationController::class, 'deleteReport'])->name('reports.delete');
        
        Route::post('/users/{user}/suspend', [\App\Http\Controllers\ModerationController::class, 'suspendUser'])->name('users.suspend');
        Route::post('/users/{user}/activate', [\App\Http\Controllers\ModerationController::class, 'activateUser'])->name('users.activate');
    });

});

Route::get('/listings/{listing}', [\App\Http\Controllers\ListingController::class, 'show'])->name('listings.show');

require __DIR__.'/auth.php';
