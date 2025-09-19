<?php

namespace Database\Seeders;

use App\Models\Classe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClasseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $noms = ['A', 'B', 'C', 'D', 'E'];
        $niveaux = [1, 2, 3, 4, 5, 6];

        foreach ($niveaux as $niveau) {
            foreach ($noms as $nom) {
                 Classe::create([
                    'nom' => $nom,      // exemple : A, B, C, D, E
                    'niveau' => $niveau // exemple : 1, 2, 3, ..., 6
                ]);
            }
        }
    }
}
