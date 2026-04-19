<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;


class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   /**
     * LISTE DES ETUDIANTS
     */
    public function index()
    {
        $students = Student::latest()->paginate(20);

        return view('students.index', compact('students'));
    }

    /**
     * FORMULAIRE CREATE
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule'   => 'required|string|max:30|unique:students,matricule',
            'first_name'  => 'required|string|max:80',
            'last_name'   => 'required|string|max:80',
            'email'       => 'required|email|max:150|unique:students,email',
            'filiere'     => 'required|string|max:20',
        ]);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Étudiant ajouté avec succès.');
    }

    /**
     * DETAIL
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * FORMULAIRE EDIT
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'matricule' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'matricule')->ignore($student->id),
            ],
            'first_name' => 'required|string|max:80',
            'last_name'  => 'required|string|max:80',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'filiere' => 'required|string|max:20',
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Étudiant modifié avec succès.');
    }

    /**
     * DELETE
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Étudiant supprimé avec succès.');
    }

    /**
     * IMPORT EXCEL / CSV
     *
     * Colonnes attendues :
     * matricule, first_name, last_name, email, filiere
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:5120',
        ]);

        $path = $request->file('file')->getRealPath();

        $rows = array_map('str_getcsv', file($path));

        if (count($rows) < 2) {
            return back()->withErrors([
                'file' => 'Fichier vide ou invalide.'
            ]);
        }

        $header = array_map('trim', $rows[0]);
        unset($rows[0]);

        DB::beginTransaction();

        try {
            foreach ($rows as $row) {

                if (count($row) < 5) {
                    continue;
                }

                $data = array_combine($header, $row);

                Student::updateOrCreate(
                    ['matricule' => trim($data['matricule'])],
                    [
                        'first_name' => trim($data['first_name']),
                        'last_name'  => trim($data['last_name']),
                        'email'      => trim($data['email']),
                        'filiere'    => trim($data['filiere']),
                    ]
                );
            }

            DB::commit();

            return redirect()
                ->route('students.index')
                ->with('success', 'Import terminé avec succès.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withErrors([
                'file' => 'Erreur import : '.$e->getMessage()
            ]);
        }
}
}