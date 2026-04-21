<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'matricule' => '2025-iai-001',
                'first_name' => 'Kleist',
                'last_name' => 'DOGBLA',
                'email' => 'kleist@iai.gmail.com',
                'filiere' => 'ITI',
            ],
            [
                'matricule' => '2025-iai-002',
                'first_name' => 'Maxime',
                'last_name' => 'IAI',
                'email' => 'maxime@iai.gmail.com',
                'filiere' => 'LPI',
            ],
            [
                'matricule' => '2025-iai-003',
                'first_name' => 'Laeticia',
                'last_name' => 'IAI',
                'email' => 'laeticia@iai.gmail.com',
                'filiere' => 'ITI',
            ],
            [
                'matricule' => '2025-iai-004',
                'first_name' => 'Jonathan',
                'last_name' => 'IAI',
                'email' => 'jonathan@iai.gmail.com',
                'filiere' => 'LPI',
            ],
        ];

        foreach ($students as $student) {
            \App\Models\Student::updateOrCreate(
                ['matricule' => $student['matricule']],
                $student
            );
        }
    }

}
