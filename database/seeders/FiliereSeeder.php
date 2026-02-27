<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Filiere;

class FiliereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Filiere::create([
            'nom' => 'Développement Digital',
            'nbr_groupe' => 3
        ]);

        Filiere::create([
            'nom' => 'Infrastructure Digitale',
            'nbr_groupe' => 2
        ]);

        Filiere::create([
            'nom' => 'Gestion des Entreprises',
            'nbr_groupe' => 4
        ]);
    }
    }
