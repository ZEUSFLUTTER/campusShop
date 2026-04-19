<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;

class ImportStudents extends Command
{
   protected $signature = 'students:import {file}';

    protected $description = 'Importer les étudiants depuis un fichier CSV';

    public function handle()
    {
        $file = storage_path('app/' . $this->argument('file'));

        if (!file_exists($file)) {
            $this->error("Fichier introuvable : $file");
            return 1;
        }

        $rows = array_map('str_getcsv', file($file));

        $header = array_map('trim', $rows[0]);
        unset($rows[0]);

        $count = 0;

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

            $count++;
        }

        $this->info("$count étudiants importés avec succès.");

        return 0;
    }
}
