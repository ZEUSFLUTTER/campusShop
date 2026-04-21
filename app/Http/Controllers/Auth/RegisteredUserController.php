<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view for students.
     */
    public function create(Request $request): Response
    {
        // Ensure parameters from signed URL are present and valid
        if (!$request->hasValidSignature()) {
            return Inertia::render('Auth/AccessRequest', [
                'status' => 'Le lien d\'activation est invalide ou a expiré.'
            ]);
        }

        $student = \App\Models\Student::where('email', $request->email)
            ->where('matricule', $request->matricule)
            ->firstOrFail();


        return Inertia::render('Auth/Register', [
            'student' => $student,
        ]);
    }

    /**
     * Display the moderator registration view.
     */
    public function createModerator(): Response
    {
        return Inertia::render('Auth/RegisterModerator');
    }

    /**
     * Handle an incoming registration request for members.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'pseudo' => 'required|string|max:50|unique:users',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'matricule' => 'required|string|exists:students,matricule',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $student = \App\Models\Student::where('matricule', $request->matricule)->first();

        // Utiliser le pseudo comme nom si first_name et last_name sont null
        $firstName = $student->first_name ?? $request->pseudo;
        $lastName = $student->last_name ?? '';
        $fullName = trim($firstName . ' ' . $lastName);

        $user = User::create([
            'name' => $fullName ?: $request->pseudo,
            'matricule' => $student->matricule,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'pseudo' => $request->pseudo,
            'email' => $student->email,
            'filiere' => $student->filiere,
            'school' => $student->school,
            'lpi' => $student->lpi,
            'password' => Hash::make($request->password),
            'role' => 'membre',
            'is_active' => true,
        ]);

        $user->markEmailAsVerified();

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('listings.index'));
    }

    /**
     * Handle an incoming registration request for moderators.
     */
    public function storeModerator(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'pseudo' => 'required|string|max:50|unique:users',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'school' => 'required|string|max:255',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'pseudo' => $request->pseudo,
            'email' => $request->email,
            'school' => $request->school,
            'password' => Hash::make($request->password),
            'role' => 'moderateur',
            'is_active' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('moderation.dashboard'));
    }
}
