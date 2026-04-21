<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccessRequestController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/AccessRequest');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:150',
            'matricule' => 'required|string|max:30',
        ]);

        $student = Student::where('email', $request->email)
            ->where('matricule', $request->matricule)
            ->first();

        if (!$student) {
            return back()->withErrors([
                'email' => 'Ces informations ne correspondent à aucun étudiant enregistré. Contactez l\'administration.',
            ]);
        }

        // On renvoie les données de l'étudiant à la vue pour afficher la suite du formulaire
        return Inertia::render('Auth/AccessRequest', [
            'student' => $student,
        ]);
    }
}
