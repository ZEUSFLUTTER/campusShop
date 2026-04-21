<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PreferencesController extends Controller
{
    public function edit(): Response
    {
        $categories = [
            ['id' => 'materiel', 'name' => 'Matériel', 'icon' => 'Package'],
            ['id' => 'vetements', 'name' => 'Vêtements', 'icon' => 'Shirt'],
            ['id' => 'cours', 'name' => 'Cours', 'icon' => 'BookOpen'],
            ['id' => 'informatique', 'name' => 'Informatique', 'icon' => 'Laptop'],
            ['id' => 'livres', 'name' => 'Livres', 'icon' => 'Library'],
            ['id' => 'autres', 'name' => 'Autres', 'icon' => 'MoreHorizontal'],
        ];

        return Inertia::render('Auth/Preferences', [
            'preferences' => auth()->user()->preferences ?? [
                'categories' => [],
                'filiere' => auth()->user()->filiere,
            ],
            'categories' => $categories,
            'filieres' => ['L1', 'L2', 'GLSI', 'ASR'],
            'is_first_login' => empty(auth()->user()->preferences),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'categories' => 'array',
            'filiere' => 'required|string|in:L1,L2,GLSI,ASR',
        ]);

        $request->user()->update([
            'preferences' => [
                'categories' => $validated['categories'],
                'filiere' => $validated['filiere'],
            ],
            'filiere' => $validated['filiere'], // Keep in sync as per CDC UC-03 step 16
        ]);

        return redirect()->route('listings.index')->with('success', 'Vos préférences ont été enregistrées.');
    }
}
