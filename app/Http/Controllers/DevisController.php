<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\DevisDisponibleMail;

class DevisController extends Controller
{
    public function validerEtGenerer($NumDossier)
    {
        // 1. Récupérer le dossier et sa dernière étude terrain
        $dossier = Dossier::with([
            'mesures' => function ($query) {
                $query->orderByDesc('created_at');
            }
        ])->where('NumDossier', $NumDossier)->firstOrFail();

        $mesure = $dossier->mesures->first();

        // Vérifier que l'étude terrain existe
        if (!$mesure) {
            return back()->with(
                'warning',
                'Impossible de générer le devis : aucune étude terrain n’est enregistrée pour ce dossier.'
            );
        }

        // 2. Récupérer les données de mesure
        $longueur = (float) $mesure->longueur;
        $changementsDirection = (int) $mesure->nombre_changements_direction;
        $changementsDiametre = (int) $mesure->nombre_changements_diametre;

        if ($longueur <= 0) {
            return back()->with(
                'warning',
                'La longueur mesurée est invalide. Vérifiez les données de l’étude terrain.'
            );
        }

        // 3. Calculer les quantités et les montants
        $prestations = [
            [
                'Materiel' => 'Bouche à clé tête ronde',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 144370,
            ],
            [
                'Materiel' => 'Compteur d’eau',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 0,
            ],
            [
                'Materiel' => 'Pose du compteur d’eau',
                'Quantite' => 1,
                'Unite' => 'pose',
                'PrixUnitaire' => 6821,
            ],
            [
                'Materiel' => 'Niche compteur classique',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 13894,
            ],
            [
                'Materiel' => 'Coude 1/4 Galva FF 26×34',
                'Quantite' => $changementsDirection,
                'Unite' => 'unité',
                'PrixUnitaire' => 996,
            ],
            [
                'Materiel' => 'Réduction Galva FF 26/15',
                'Quantite' => $changementsDiametre,
                'Unite' => 'unité',
                'PrixUnitaire' => 996,
            ],
            [
                'Materiel' => 'Robinet d’arrêt DN 15',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 851,
            ],
            [
                'Materiel' => 'Mamelon fileté droit 1521 Galva',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 851,
            ],
            [
                'Materiel' => 'Colle PVC en tube 125 MG',
                'Quantite' => 1,
                'Unite' => 'tube',
                'PrixUnitaire' => 0,
            ],
            [
                'Materiel' => 'Béton pour butée et calage',
                'Quantite' => 0.02,
                'Unite' => 'm³',
                'PrixUnitaire' => 95223,
            ],
            [
                'Materiel' => 'Tuyau PVC 16 bars DN 32',
                'Quantite' => round($longueur * 1.10, 2),
                'Unite' => 'mètre',
                'PrixUnitaire' => 5278,
            ],
            [
                'Materiel' => 'Robinet PC 25',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 6005,
            ],
            [
                'Materiel' => 'Collier GB/PVC 63',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 5755,
            ],
            [
                'Materiel' => 'Tuyau Galva 26×34',
                'Quantite' => 1,
                'Unite' => 'unité',
                'PrixUnitaire' => 2304,
            ],
        ];

        foreach ($prestations as &$prestation) {
            $prestation['Montant'] = (int) round(
                $prestation['Quantite'] * $prestation['PrixUnitaire']
            );
        }
        unset($prestation);

        // 4. Calculer le total HT, la TVA et le TTC
        $totalHT = array_sum(array_column($prestations, 'Montant'));
        $tva = (int) round($totalHT * 0.20);
        $totalTTC = $totalHT + $tva;

        // 5. Enregistrer le devis et valider le dossier
        DB::transaction(function () use (
            $dossier,
            $prestations
        ) {
            // Éviter les doublons si l'administrateur clique plusieurs fois
            $dossier->devis()->delete();

            foreach ($prestations as $prestation) {
                $dossier->devis()->create($prestation);
            }

            $dossier->statut = 'Validé';
            $dossier->save();
        });

        // 6. Envoyer l'email après l'enregistrement en base
        try {
            Mail::to($dossier->Mail)->send(
                new DevisDisponibleMail(
                    $dossier,
                    $prestations,
                    $totalHT,
                    $tva,
                    $totalTTC
                )
            );
        } catch (\Throwable $e) {
            Log::error('Erreur envoi email devis : ' . $e->getMessage());

            return redirect()
                ->route('admin.dashboard')
                ->with(
                    'warning',
                    'Dossier validé et devis généré, mais l’envoi de l’email a échoué.'
                );
        }

        // 7. Retourner à la liste des dossiers avec une alerte
        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Dossier validé et devis généré avec succès. Le demandeur a été informé par email.'
            );
    }
}
