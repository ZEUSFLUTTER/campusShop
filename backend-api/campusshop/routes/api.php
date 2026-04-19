<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ListingController;
use App\Http\Controllers\Api\ListingPhotoController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ModeratorController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────
// Routes publiques (sans authentification)
// ─────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Annonces publiques
Route::get('/listings',      [ListingController::class, 'index']);
Route::get('/listings/{listing}', [ListingController::class, 'show']);

// ─────────────────────────────────────────
// Routes protégées (authentification requise)
// ─────────────────────────────────────────
Route::middleware(['auth:sanctum', 'active'])->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    [AuthController::class, 'me']);

    // Annonces
    Route::post('/listings',                    [ListingController::class, 'store']);
    Route::put('/listings/{listing}',           [ListingController::class, 'update']);
    Route::delete('/listings/{listing}',        [ListingController::class, 'destroy']);
    Route::patch('/listings/{listing}/status',  [ListingController::class, 'updateStatus']);

    // Photos
    Route::post('/listings/{listing}/photos',  [ListingPhotoController::class, 'store']);
    Route::delete('/photos/{photo}',           [ListingPhotoController::class, 'destroy']);

    // Conversations
    Route::get('/conversations',              [ConversationController::class, 'index']);
    Route::post('/conversations',             [ConversationController::class, 'store']);
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);

    // Messages
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store']);

    // Favoris
    Route::get('/favorites',                    [FavoriteController::class, 'index']);
    Route::post('/favorites/{listing}',         [FavoriteController::class, 'store']);
    Route::delete('/favorites/{listing}',       [FavoriteController::class, 'destroy']);

    // Signalements
    Route::post('/reports', [ReportController::class, 'store']);

    // ─────────────────────────────────────────
    // Routes Modérateur
    // ─────────────────────────────────────────
    Route::middleware('moderator')->prefix('moderator')->group(function () {

        // Annonces
        Route::get('/listings/pending',                  [ModeratorController::class, 'pendingListings']);
        Route::put('/listings/{listing}/validate',       [ModeratorController::class, 'validateListing']);
        Route::put('/listings/{listing}/hide',           [ModeratorController::class, 'hideListing']);
        Route::delete('/listings/{listing}',             [ModeratorController::class, 'destroyListing']);

        // Utilisateurs
        Route::put('/users/{user}/ban',                  [ModeratorController::class, 'banUser']);
        Route::put('/users/{user}/unban',                [ModeratorController::class, 'unbanUser']);
    });
});