<?php

namespace Database\Seeders;

use App\Models\Ue;
use Illuminate\Database\Seeder;

class UeSeeder extends Seeder
{
    public function run(): void
    {
        // [code, intitulé, catégorie, crédits, [[ECU, cours, tp, tpe], ...]]
        $ues = [
            ['CLC 1501', 'Circuits logiques combinatoires et séquentiels', 'fondamentale', 4, [
                ['Circuits logiques combinatoires', 21, 14, 15],
                ['Circuits logiques séquentiels',   21, 14, 15],
            ]],
            ['FEL 1502', 'Fonctions électroniques', 'fondamentale', 4, [
                ['Fonctions électroniques', 42, 28, 30],
            ]],
            ['INF 1501', 'Processus aléatoires', 'fondamentale', 4, [
                ['Processus aléatoires', 42, 28, 30],
            ]],
            ['REL 1504', 'Réseaux locaux', 'specialite', 4, [
                ['Réseaux locaux', 42, 28, 30],
            ]],
            ['OEA 1505', 'Théorie des ondes électromagnétiques et applications', 'specialite', 4, [
                ['Théorie des ondes électromagnétiques et applications', 42, 28, 30],
            ]],
            ['SEL 1506', "Systèmes d'exploitation - Logiciels libres", 'methodologie', 3, [
                ["Systèmes d'exploitation - Logiciels libres", 28, 28, 19],
            ]],
            ['POO 1507', 'Programmation Orientée Objet', 'methodologie', 5, [
                ['Conception orientée objet', 28, 0, 22],
                ['Langage C++',               28, 28, 19],
            ]],
            ['ANT 1508', 'Anglais scientifique initial', 'culture', 2, [
                ['Anglais scientifique initial', 28, 0, 22],
            ]],
        ];

        foreach ($ues as [$code, $intitule, $categorie, $credits, $ecus]) {
            // updateOrCreate : on peut relancer le seeder sans créer de doublons
            $ue = Ue::updateOrCreate(
                ['code' => $code],
                ['intitule' => $intitule, 'categorie' => $categorie, 'semestre' => 5, 'credits' => $credits]
            );

            foreach ($ecus as [$nom, $cours, $tp, $tpe]) {
                $ue->ecus()->updateOrCreate(
                    ['intitule' => $nom],
                    ['heures_cours' => $cours, 'heures_tp' => $tp, 'heures_tpe' => $tpe]
                );
            }
        }
    }
}
