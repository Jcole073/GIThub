<?php

namespace App\Services;

use App\Models\Note;
use App\Models\Ue;
use App\Models\User;

class MoyenneService
{
    public const SEUIL_UE = 12;   // moyenne minimale d'une UE, comparée SANS arrondi

    public const SEUIL_PASSAGE = 80;   // % de crédits d'UE à valider (enjambement)

    private const EPS = 1e-9; // tolérance de calcul décimal, pas un arrondi

    // Pour l'affichage : on TRONQUE (11,996 devient 11,99), jamais « 12,00 » pour une UE refusée
    public static function tronque(?float $x): ?float
    {
        return $x === null ? null : floor($x * 100 + self::EPS) / 100;
    }

    public function bulletin(User $user, int $semestre = 5): array
    {
        // Les notes PUBLIÉES de CET élève, en une requête, groupées par matière
        $parEcu = Note::query()
            ->join('evenements', 'evenements.id', '=', 'notes.evenement_id')
            ->whereNotNull('evenements.publie_le')
            ->where('notes.user_id', $user->id)
            ->whereNotNull('notes.note')
            ->whereNotNull('evenements.ecu_id')
            ->whereNotNull('evenements.pourcentage')
            ->get(['notes.note', 'evenements.ecu_id', 'evenements.pourcentage'])
            ->groupBy('ecu_id');

        $ues = Ue::with('ecus')->where('semestre', $semestre)->orderBy('code')->get();

        $lignes = [];
        $sommeSemestre = 0.0;
        $creditsAvecMoyenne = 0;
        $creditsValides = 0;
        $creditsTotal = 0;
        $toutComplet = true;
        $toutValide = true;

        foreach ($ues as $ue) {
            $sommePoids = (float) $ue->ecus->sum('poids');
            $sommeUe = 0.0;
            $poidsNotes = 0.0;
            $ueComplete = $ue->ecus->isNotEmpty();
            $ecus = [];

            foreach ($ue->ecus as $ecu) {
                // Poids de l'ECU dans l'UE (repli sur des poids égaux si tous valent 0)
                $poids = $sommePoids > 0 ? (float) $ecu->poids : 1.0;

                $notes = $parEcu->get($ecu->id, collect());
                $pct = (float) $notes->sum('pourcentage');

                // Note de l'ECU = moyenne des événements selon leur pourcentage
                $moyenne = $pct > 0
                    ? $notes->sum(fn ($n) => (float) $n->note * (float) $n->pourcentage) / $pct
                    : null;
                // Complète : ses événements publiés (avec une note pour cet élève) totalisent 100 %
                $complete = $pct >= 100 - self::EPS;

                if ($moyenne !== null) {
                    $sommeUe += $moyenne * $poids;
                    $poidsNotes += $poids;
                }
                if (! $complete) {
                    $ueComplete = false;
                }

                $ecus[] = [
                    'ecu' => $ecu,
                    'poids' => $poids,
                    'moyenne' => $moyenne,
                    'pct_note' => $pct,       // part de la note déjà publiée, sur 100
                    'complete' => $complete,
                ];
            }

            $moyenneUe = $poidsNotes > 0 ? $sommeUe / $poidsNotes : null;
            $validee = $ueComplete && $moyenneUe !== null && $moyenneUe >= self::SEUIL_UE - self::EPS;

            $creditsTotal += $ue->credits;
            if ($moyenneUe !== null) {
                $sommeSemestre += $moyenneUe * $ue->credits;   // poids d'une UE = ses crédits
                $creditsAvecMoyenne += $ue->credits;
            }
            if ($validee) {
                $creditsValides += $ue->credits;
            } else {
                $toutValide = false;
            }
            if (! $ueComplete) {
                $toutComplet = false;
            }

            $lignes[] = [
                'ue' => $ue,
                'ecus' => $ecus,
                'moyenne' => $moyenneUe,
                'complete' => $ueComplete,
                'validee' => $validee,
            ];
        }

        // Aucun verdict tant que toutes les UE ne sont pas complètes
        $decision = null;
        if ($toutComplet && $creditsTotal > 0) {
            $decision = $toutValide
                ? 'valide'
                : ($creditsValides * 100 >= self::SEUIL_PASSAGE * $creditsTotal ? 'enjambement' : 'ajourne');
        }

        return [
            'semestre' => $semestre,
            'ues' => $lignes,
            'moyenne' => $creditsAvecMoyenne > 0 ? $sommeSemestre / $creditsAvecMoyenne : null,
            'provisoire' => ! $toutComplet,
            'credits_valides' => $creditsValides,
            'credits_total' => $creditsTotal,
            'decision' => $decision,   // valide | enjambement | ajourne | null
        ];
    }
}
