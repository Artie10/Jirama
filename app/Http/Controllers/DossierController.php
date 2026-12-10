<?php

namespace App\Http\Controllers;
use App\Mail\DemandeRefuseeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\Dossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\JournalEvenement;
use Illuminate\Validation\ValidationException;
class DossierController extends Controller
{



/**
 * Modifier un document du dossier existant du client.
 */


    /**
 * Afficher le formulaire de nouvelle demande
 */


public function create()
{
    return view('components.client.DemandeRaccordement');
}
    /**
     * Enregistrer une demande de raccordement.
     */
    public function store(Request $request)
    {
        // 1. Validation des informations et des documents
        $validated = $request->validate([
            'statut_demandeur' => [
                'required',
                Rule::in(['proprietaire', 'mandataire']),
            ],

            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:150'],

            'cin' => [
                'required',
                'regex:/^[0-9]{12}$/',
                'unique:dossiers,Cin',
            ],

            'telephone' => ['required', 'string', 'max:20'],

            'email' => [
                'required',
                'email',
                'max:191',
                'unique:dossiers,Mail',
            ],

            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'photo_identite' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'justificatif_domicile' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:5120',
            ],

            'cin_document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'demande_signee' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'certification' => ['required', 'accepted'],
        ], [
            'cin.regex' => 'Le CIN doit contenir exactement 12 chiffres.',
            'cin.unique' => 'Ce CIN est déjà associé à un dossier.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'justificatif_domicile.required' => 'Le justificatif de domicile est obligatoire.',
            'cin_document.required' => 'La copie de la CIN est obligatoire.',
            'demande_signee.required' => 'La demande signée est obligatoire.',
            'certification.accepted' => 'Vous devez accepter la déclaration sur l’honneur.',
        ]);

        // 2. Stocker les documents
        $fichiers = [];

        try {
            $fichiers['residence_img'] = $request
                ->file('justificatif_domicile')
                ->store('residence', 'public');

            $fichiers['Dmd_img'] = $request
                ->file('demande_signee')
                ->store('Demande', 'public');

            $fichiers['cin_document'] = $request
                ->file('cin_document')
                ->store('dossiers/cin', 'public');

            if ($request->hasFile('photo_identite')) {
                $fichiers['photo_identite'] = $request
                    ->file('photo_identite')
                    ->store('dossiers/photos', 'public');
            }

            // 3. Créer le dossier dans la base
            $dossier = DB::transaction(function () use (
                $validated,
                $fichiers
            ) {
                do {
                    $numero = 'DOS-ANT-'
                        . now()->format('Ymd')
                        . '-'
                        . Str::upper(Str::random(6));
                } while (
                    Dossier::where('NumDossier', $numero)->exists()
                );

                return Dossier::create([
                    'NumDossier' => $numero,

                    'Nom' => trim(
                        $validated['nom'] . ' ' . $validated['prenom']
                    ),

                    'Mail' => $validated['email'],
                    'Cin' => $validated['cin'],
                    'telephone' => $validated['telephone'],
                    'password' => $validated['password'],

                    'statut_demandeur' => $validated['statut_demandeur'],

                    'residence_img' => $fichiers['residence_img'],
                    'Dmd_img' => $fichiers['Dmd_img'],
                    'cin_document' => $fichiers['cin_document'],

                    'photo_identite' => $fichiers['photo_identite'] ?? null,

                    // Aucun document d'autorisation distinct
                    // n'est demandé par le formulaire actuel.
                    'autorisation_img' => null,

                    'statut' => 'En attente',
                ]);
            });
        } catch (\Throwable $e) {
            // Nettoyer les fichiers si leur enregistrement échoue.
            foreach ($fichiers as $chemin) {
                Storage::disk('public')->delete($chemin);
            }

            throw $e;
        }

        // 4. Connecter le demandeur pour la vérification de son e-mail
        Auth::guard('client')->login($dossier);
        $request->session()->regenerate();

        // 5. Envoyer le lien de vérification
        $dossier->sendEmailVerificationNotification();

        return redirect()
            ->route('verification.notice')
            ->with(
                'success',
                'Votre demande a été enregistrée. Vérifiez votre boîte e-mail pour confirmer votre adresse.'
            );


        $dossier = Auth::guard('client')->user();

            $mesures = $dossier->mesures;

                return view('components.client.dashboard', compact('dossier', 'mesures'));
    }

    //TRAITEMENT DE DOSSIER ADMIN
    public function traiter($NumDossier)
{
    // Récupérer le dossier demandé
    $dossier = Dossier::with([
        'mesures' => function ($query) {
            $query->orderByDesc('created_at');
        }
    ])
    ->where('NumDossier', $NumDossier)
    ->firstOrFail();

    // Récupérer sa dernière mesure
    $mesure = $dossier->mesures->first();

    return view('traitement-dossier', [
        'dossier' => $dossier,
        'mesure' => $mesure,
    ]);
}
// AUTORISER LA RÉGULARISATION DU DOSSIER
public function autoriserModification(Request $request, $NumDossier)
{
    $dossier = Dossier::where('NumDossier', $NumDossier)
        ->firstOrFail();

    $documentsDisponibles = [
        'photo_identite',
        'justificatif_domicile',
        'piece_identite',
        'demande_signee',
        'autorisation_passage',
        'photos_terrain',
    ];

    $validated = $request->validate([
        'documents_a_modifier' => ['required', 'array', 'min:1'],
        'documents_a_modifier.*' => [
            'required',
            'string',
            Rule::in($documentsDisponibles),
        ],
    ]);

    $dossier->documents_a_modifier = array_values(
        array_unique($validated['documents_a_modifier'])
    );

    $dossier->modification_autorisee = true;
    $dossier->statut = 'En attente';
    $dossier->save();

    JournalEvenement::create([
        'NumDossier' => $dossier->NumDossier,
        'type' => 'validation',
        'titre' => 'Régularisation demandée',
        'description' => 'Documents à corriger : '
            . implode(', ', $dossier->documents_a_modifier),
        'acteur' => 'Administrateur',
    ]);

    return back()->with(
        'success',
        'Les documents à régulariser ont été enregistrés.'
    );
}

public function refuserDemande(Request $request, $NumDossier)
{
    $validated = $request->validate([
        'motif_refus' => [
            'required',
            Rule::in([
                'eloignement_reseau',
                'capacite_insuffisante',
            ]),
        ],
    ]);

    $motifs = [
        'eloignement_reseau' =>
            'Éloignement du réseau de distribution',

        'capacite_insuffisante' =>
            'Capacité insuffisante du réseau',
    ];

    $dossier = Dossier::where('NumDossier', $NumDossier)
        ->firstOrFail();

    // Enregistrer le refus
    $dossier->motif_refus = $validated['motif_refus'];
    $dossier->statut = 'Refusé';
    $dossier->modification_autorisee = false;
    $dossier->documents_a_modifier = [];
    $dossier->save();

    // Envoyer l'email au demandeur
   // Envoyer l'email avant de supprimer le compte
try {
    Mail::to($dossier->Mail)->send(
        new DemandeRefuseeMail(
            $dossier,
            $motifs[$validated['motif_refus']]
        )
    );
} catch (\Throwable $e) {
    Log::error('Erreur email refus : ' . $e->getMessage());

    return redirect()->route('admin.dashboard')
        ->with('warning', 'Email non envoyé. Le dossier a été conservé.');
}

// Récupérer les fichiers du dossier
$fichiers = [
    $dossier->Dmd_img,
    $dossier->residence_img,
    $dossier->autorisation_img,
    $dossier->photo_identite,
    $dossier->cin_document,
    $dossier->photos_terrain,
];

// Récupérer également les plans des mesures
$mesures = $dossier->mesures()->get();

foreach ($mesures as $mesure) {
    if ($mesure->plan_image) {
        $fichiers[] = $mesure->plan_image;
    }
}

// Supprimer les données liées et le compte
try {
    DB::transaction(function () use ($dossier) {
        $dossier->evenements()->delete();
        $dossier->mesures()->delete();
        $dossier->delete();
    });

    // Supprimer les fichiers physiques
    Storage::disk('public')->delete(
        array_filter($fichiers)
    );

    return redirect()->route('admin.dashboard')
        ->with('success', 'Demande refusée. Email envoyé. Suppression du compte et du dossier achevée avec succès.');

} catch (\Throwable $e) {

    Log::error('Erreur suppression dossier refusé : ' . $e->getMessage());

    return redirect()->route('admin.dashboard')
        ->with('warning', 'Email envoyé, mais la suppression du compte et du dossier a échoué.');
}
}

//MODIFIER DOCUMENT
public function modifierDocument(Request $request)
{
    $client = Auth::guard('client')->user();

    abort_unless($client, 403);

    if (!$client->hasVerifiedEmail()) {
        return redirect()->route('verification.notice');
    }

    // 1. Validation
    $validated = $request->validate([
        'type_document' => [
            'required',
            Rule::in([
                'photo_identite',
                'justificatif_domicile',
                'piece_identite',
                'demande_signee',
                'autorisation_passage',
                'photos_terrain',
            ]),
        ],
        'fichier' => [
            'required',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:15360',
        ],
    ]);

    // 2. Correspondance avec les colonnes de la BD
    $colonnes = [
        'photo_identite' => 'photo_identite',
        'justificatif_domicile' => 'residence_img',
        'piece_identite' => 'cin_document',
        'demande_signee' => 'Dmd_img',
        'autorisation_passage' => 'autorisation_img',
        'photos_terrain' => 'photos_terrain',
    ];

    $type = $validated['type_document'];
    $colonne = $colonnes[$type];

    // 3. Documents déposables une seule fois
    $depotUnique = [
        'autorisation_passage',
        'photos_terrain',
    ];

    $chemin = null;
    $ancienFichier = null;

    try {

        DB::transaction(function () use (
            $client,
            $request,
            $type,
            $colonne,
            $depotUnique,
            &$chemin,
            &$ancienFichier
        ) {

            // Recharger le dossier et verrouiller sa ligne
            $dossier = Dossier::where(
                'NumDossier',
                $client->NumDossier
            )->lockForUpdate()->firstOrFail();

            // 4. Vérifier l'autorisation de l'administrateur
            $documentsAutorises = $dossier->documents_a_modifier ?? [];

            if (!in_array($type, $documentsAutorises)) {
                throw ValidationException::withMessages([
                    'fichier' => 'Ce document n’a pas été sélectionné par votre instructeur.',
                ]);
            }

            // 5. Vérifier les dépôts uniques
            if (
                in_array($type, $depotUnique)
                && !empty($dossier->{$colonne})
            ) {
                throw ValidationException::withMessages([
                    'fichier' => 'Ce document a déjà été déposé et ne peut pas être remplacé.',
                ]);
            }

            // 6. Conserver l'ancien chemin
            $ancienFichier = $dossier->{$colonne};

            // 7. Enregistrer le nouveau fichier
            $chemin = $request->file('fichier')->store(
                'dossiers/' . $dossier->NumDossier,
                'public'
            );

            if (!$chemin) {
                throw new \RuntimeException(
                    'Impossible d’enregistrer le fichier.'
                );
            }

            // 8. Mettre à jour le document
            $dossier->{$colonne} = $chemin;

            // 9. Retirer uniquement le document déposé
            $documentsRestants = array_values(array_diff(
                $documentsAutorises,
                [$type]
            ));

            $dossier->documents_a_modifier = $documentsRestants;
            $dossier->modification_autorisee = !empty($documentsRestants);

            $dossier->save();

            // 10. Journal de traçabilité
            JournalEvenement::create([
                'NumDossier' => $dossier->NumDossier,
                'type' => 'validation',
                'titre' => 'Document rectificatif déposé',
                'description' =>
                    'Le client a déposé le document : '
                    . $type . '. En attente de vérification.',
                'acteur' => $dossier->Nom,
            ]);
        });

    } catch (\Throwable $e) {

        // Supprimer le nouveau fichier si la transaction échoue
        if ($chemin) {
            Storage::disk('public')->delete($chemin);
        }

        throw $e;
    }

    // 11. Supprimer l'ancien fichier après validation
    if (
        !in_array($type, $depotUnique)
        && !empty($ancienFichier)
        && $ancienFichier !== $chemin
    ) {
        Storage::disk('public')->delete($ancienFichier);
    }

    return redirect()
        ->route('devis')
        ->with('success', 'Votre document a été enregistré avec succès.');
}



    //TRAITEMENT DOSSIER ADMIN

      public function index(Request $request)
    {
     $query = Dossier::with([
    'mesures' => function ($query) {
        $query->latest('created_at');
    }
])
->whereNotIn('statut', [
    'Validé',
    'Refusé',
]);
        // Recherche par référence, nom ou commune
        if ($request->filled('q')) {
            $recherche = $request->input('q');

            $query->where(function ($q) use ($recherche) {
                $q->where('NumDossier', 'like', "%{$recherche}%")
                    ->orWhere('Nom', 'like', "%{$recherche}%")
                    ->orWhere('Mail', 'like', "%{$recherche}%");
            });
        }

        // Filtrage selon le statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->input('statut'));
        }

        $dossiers = $query
            ->orderBy('created_at', 'asc')
            ->paginate(10)
            ->withQueryString();

        $selectedDossier = $dossiers->first();
        $selectedMesure = $selectedDossier
    ? $selectedDossier->mesures->first()
    : null;
        $waitingCount = dossier::count();

        $urgentCount = dossier::where('statut', 'urgent')->count();

        return view('tableauxDeBordAdmin', [
            'dossiers' => $dossiers,
            'selectedDossier' => $selectedDossier,
            'userName' => 'Administrateur',
            'userRole' => 'Pôle Raccordement',
            'waitingCount' => $waitingCount,
            'urgentCount' => $urgentCount,
            'averageDelay' => 'Non calculé',
            'selectedMesure' => $selectedMesure,
        ]);
    }
}



