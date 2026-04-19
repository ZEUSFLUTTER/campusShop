<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * LISTE DES UTILISATEURS
     */
    public function index()
    {
        $users = User::latest()->paginate(20);

        return view('users.index', compact('users'));
    }

    /**
     * FORMULAIRE CREATE
     */
    public function create()
    {
        $students = Student::orderBy('last_name')->get();

        return view('users.create', compact('students'));
    }

    /**
     * STORE
     * Création manuelle d'un compte user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|exists:students,matricule|unique:users,matricule',
            'pseudo'    => 'required|string|max:50|unique:users,pseudo',
            'password'  => 'required|confirmed|min:8',
            'role'      => 'required|in:student,moderateur,admin',
            'is_active' => 'nullable|boolean',
        ]);

        $student = Student::where('matricule', $request->matricule)->firstOrFail();

        User::create([
            'matricule'    => $student->matricule,
            'first_name'   => $student->first_name,
            'last_name'    => $student->last_name,
            'pseudo'       => $request->pseudo,
            'email'        => $student->email,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'filiere'      => $student->filiere,
            'preferences'  => [],
            'is_active'    => $request->boolean('is_active', true),
            'banned_until' => null,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * DETAIL
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * FORMULAIRE EDIT
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'pseudo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'pseudo')->ignore($user->id),
            ],
            'role' => 'required|in:student,moderateur,admin',
            'is_active' => 'nullable|boolean',
            'password' => 'nullable|confirmed|min:8',
        ]);

        $data = [
            'pseudo' => $request->pseudo,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * SUPPRESSION
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * SUSPENDRE UTILISATEUR
     */
    public function suspend(Request $request, User $user)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $user->update([
            'banned_until' => now()->addDays($request->days),
            'is_active' => false,
        ]);

        return back()->with('success', 'Utilisateur suspendu.');
    }

    /**
     * LEVER SUSPENSION
     */
    public function unsuspend(User $user)
    {
        $user->update([
            'banned_until' => null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Suspension retirée.');
    }

    /**
     * ACTIVER / DESACTIVER
     */
    public function toggleStatus(User $user)
    {
        $user->update([
            'is_active' => !$user->is_active
        ]);

        return back()->with('success', 'Statut mis à jour.');
    }
}

