<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class ConnexionController extends Controller
{
    public function registerUser(Request $request)
    {
    $request->validate([
    'matricule' => 'required|exists:students,matricule|unique:users,matricule',
    'email' => 'required|email',
    'pseudo' => 'required|string|max:50|unique:users,pseudo',
    'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)],
    ]);

    // chercher étudiant
    $student = Student::where('matricule', $request->matricule)->first();

    // vérification 
    if ($student->email !== $request->email) {
    return back()->withErrors([
        'email' => 'Email incorrect pour ce matricule.'
    ]);}

    // création user
    $user = User::create([
        'matricule' => $student->matricule,
        'first_name' => $student->first_name,
        'last_name' => $student->last_name,
        'pseudo' => $request->pseudo,
        'email' => $student->email, // on prend celui de la base
        'filiere' => $student->filiere,
        'password' => Hash::make($request->password),
        
    ]);

    event(new Registered($user));
    Auth::login($user);

return redirect()->route('dashboard');
    }

    
}
