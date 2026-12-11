@props(['dossier', 'mesure' => null, 'evenements' => collect()])

@php
    $dateDepot = $dossier->created_at ? $dossier->created_at->format('d/m/Y') : 'Non renseignée';

    $statut = $dossier->statut ?? 'En attente';

    $statuts = [
        'en_attente' => 'En attente de traitement',
        'en_cours' => 'Dossier en cours de traitement',
        'valide' => 'Dossier validé',
        'refuse' => 'Dossier refusé',
        'incomplet' => 'Complément demandé',
    ];

    $statutAffiche = $statuts[strtolower($statut)] ?? $statut;

    //Suivi de dossier
    // Étape 1 : dépôt du dossier
    $dateDepot = $dossier->created_at ? $dossier->created_at->format('d/m/Y') : 'Non renseignée';

    // Étape 2 : visite technique
    $mesureEffectuee = $mesure !== null;

    $dateMesure = $mesure?->date ? $mesure->date->format('d/m/Y') : null;

    $longueurMesuree = $mesure?->longueur;

    // Étape 3 : calcul du devis
    $autorisationRequise = $mesure?->autorisation === 'Oui';

    // Déterminer l'étape actuelle
    if (!$mesureEffectuee) {
        $etapeActuelle = 2;
    } else {
        $etapeActuelle = 3;
    }
@endphp


<div class="dossier-page">
    {{-- En-tête du dossier --}}
    <div class="dossier-entete">

        <div class="dossier-infos">
            <span class="dossier-type">
                BRANCHEMENT EAU RÉSIDENTIEL NEUF
            </span>

            <span class="dossier-date">

                Dossier déposé {{ $dateDepot }}
            </span>

            <span class="dossier-ville">

                {{ $dossier->Nom }}
            </span>
        </div>

        <div class="dossier-titre">
            <h1>Dossier N° {{ $dossier->NumDossier }}</h1>

            <span class="dossier-statut">
                <i class="fas fa-exclamation-circle"></i>
                {{ $statutAffiche }}
            </span>
        </div>

        <p class="dossier-adresse">
            Adresse e-mail : {{ $dossier->Mail }}
            • Téléphone : {{ $dossier->telephone ?? 'Non renseigné' }}
        </p>

    </div>


    {{-- Notification prioritaire --}}

    @php
        $messagesDocuments = [
            'photo_identite' => [
                'titre' => "Nouvelle photo d'identité requise",
                'message' => "Votre instructeur demande une nouvelle photo d'identité afin de compléter votre dossier.",
            ],

            'justificatif_domicile' => [
                'titre' => 'Justificatif de domicile à fournir',
                'message' =>
                    "Votre justificatif de domicile doit être complété ou remplacé pour permettre la poursuite de l'instruction.",
            ],

            'piece_identite' => [
                'titre' => "Pièce d'identité à régulariser",
                'message' =>
                    "Votre instructeur demande une nouvelle copie de votre pièce d'identité (CIN ou passeport).",
            ],

            'demande_signee' => [
                'titre' => 'Demande de branchement à corriger',
                'message' => 'Votre demande de branchement signée doit être complétée ou remplacée.',
            ],

            'autorisation_passage' => [
                'titre' => 'Autorisation de passage sur terrain privé requise',
                'message' =>
                    'Suite au tracé technique effectué sur site, le raccordement nécessite une autorisation de passage. Une convention signée avec le propriétaire du terrain est nécessaire.',
            ],

            'photos_terrain' => [
                'titre' => 'Photos du terrain requises',
                'message' =>
                    "Votre instructeur demande des photographies complémentaires du terrain afin de poursuivre l'étude technique.",
            ],
        ];
        $messagesRefus = [
            'eloignement_reseau' => [
                'titre' => 'Demande refusée : éloignement du réseau',
                'message' =>
                    "Votre demande de branchement a été refusée en raison de l'éloignement de votre habitation par rapport au réseau de distribution.",
            ],

            'capacite_insuffisante' => [
                'titre' => 'Demande refusée : capacité insuffisante du réseau',
                'message' =>
                    "Votre demande de branchement a été refusée car le réseau de distribution ne dispose pas d'une capacité suffisante pour assurer votre raccordement.",
            ],
        ];

        $documentsNotification = collect($dossier->documents_a_modifier ?? [])
            ->filter(fn($type) => isset($messagesDocuments[$type]))
            ->values();
        $notificationRefus = $messagesRefus[$dossier->motif_refus] ?? null;
    @endphp

    @if ($dossier->modification_autorisee && $documentsNotification->isNotEmpty())

        <div class="notification-prioritaire">

            <div class="notification-icone">
                !
            </div>

            <div class="notification-contenu">

                <div class="notification-entete">

                    <span class="notification-label">
                        NOTIFICATION PRIORITAIRE DE L'INSTRUCTEUR
                    </span>

                    <span class="notification-date">
                        • {{ $documentsNotification->count() }} document(s) à régulariser
                    </span>

                </div>

                <h3>
                    Documents complémentaires demandés
                </h3>

                <p>
                    Après étude de votre dossier, votre instructeur vous demande
                    de compléter ou de remplacer les documents suivants :
                </p>

                <ul class="notification-liste-documents">

                    @foreach ($documentsNotification as $type)
                        <li>
                            <strong>
                                {{ $messagesDocuments[$type]['titre'] }}
                            </strong>

                            <p>
                                {{ $messagesDocuments[$type]['message'] }}
                            </p>
                        </li>
                    @endforeach

                </ul>

            </div>

            <div class="notification-actions">

                <a href="{{ route('devis') }}" class="btn-deposer">
                    <i class="far fa-file-pdf"></i>
                    Régulariser mon dossier
                </a>

            </div>

        </div>

    @endif
    @if ($dossier->statut === 'Refusé' && $notificationRefus)
        <div class="notification-prioritaire">

            <div class="notification-icone">
                !
            </div>

            <div class="notification-contenu">

                <div class="notification-entete">
                    <span class="notification-label">
                        NOTIFICATION DE REFUS DE L'INSTRUCTEUR
                    </span>

                    <span class="notification-date">
                        • Demande refusée
                    </span>
                </div>

                <h3>
                    {{ $notificationRefus['titre'] }}
                </h3>

                <p>
                    {{ $notificationRefus['message'] }}
                </p>

                <p>
                    Numéro de dossier :
                    <strong>{{ $dossier->NumDossier }}</strong>
                </p>

            </div>

        </div>
    @endif

    {{-- Suivi --}}

    <div class="cycle-dossier">

        <div class="cycle-header">
            <div>
                <span class="cycle-surtitre">
                    ÉTAT D'AVANCEMENT RÉGLEMENTAIRE
                </span>
                <h2>Phases du cycle de raccordement</h2>
            </div>

            <div class="cycle-indicateur">
                <span class="indicateur-point"></span>

                Étape {{ $etapeActuelle }} sur 3 :
                @if ($etapeActuelle === 2)
                    Visite technique en attente
                @else
                    devis disponible
                @endif
            </div>
        </div>

        <div class="cycle-etapes">

            {{-- ÉTAPE 1 --}}
            <div class="cycle-etape terminee">

                <div class="etape-icone">✓</div>

                <div class="etape-ligne">
                    <span>Étape 1</span>
                    <span class="etape-badge">Déposé</span>
                </div>

                <h3>Dépôt & Conformité</h3>

                <p>
                    Dossier déposé le {{ $dateDepot }}.
                    Statut : {{ $dossier->statut ?? 'En attente' }}.
                </p>

            </div>


            {{-- ÉTAPE 2 --}}
            <div class="cycle-etape {{ $mesureEffectuee ? 'terminee' : 'actuelle' }}">

                <div class="etape-icone">
                    {{ $mesureEffectuee ? '✓' : '▤' }}
                </div>

                <div class="etape-ligne">
                    <span>
                        Étape 2
                        @if (!$mesureEffectuee)
                            · Actuelle
                        @endif
                    </span>

                    <span class="etape-badge">
                        @if ($mesureEffectuee)
                            {{ $longueurMesuree }} m mesurés
                        @else
                            En attente
                        @endif
                    </span>
                </div>

                <h3>Visite Technique Terrain</h3>

                <p>
                    @if ($mesureEffectuee)
                        Réalisée le {{ $dateMesure }}.
                        Distance réseau mesurée :
                        {{ $longueurMesuree }} m.
                    @else
                        La visite technique de votre terrain
                        n'a pas encore été effectuée.
                    @endif
                </p>

            </div>


            {{-- ÉTAPE 3 --}}

            @php
                $dossierValide = $dossier->statut === 'Validé';
            @endphp

            <div
                class="cycle-etape
    {{ $dossierValide ? 'terminee' : ($etapeActuelle === 3 ? 'actuelle' : 'avenir') }}">

                <div class="etape-icone">
                    {{ $dossierValide ? '✓' : '⊖' }}
                </div>

                <div class="etape-ligne">
                    <span>
                        Étape 3
                        @if ($dossierValide)
                            · Terminée
                        @elseif ($etapeActuelle === 3)
                            · Actuelle
                        @endif
                    </span>

                    <span
                        class="etape-badge
            {{ $dossierValide ? 'terminee' : ($autorisationRequise ? 'alerte' : '') }}">

                        @if ($dossierValide)
                            Devis disponible
                        @elseif (!$mesureEffectuee)
                            À venir
                        @elseif ($autorisationRequise)
                            Attente pièce
                        @else
                            En attente de calcul
                        @endif

                    </span>
                </div>

                <h3>Calcul du Devis (PTF)</h3>

                <p>
                    @if ($dossierValide)
                        Votre dossier a été validé et votre devis est disponible.
                    @elseif (!$mesureEffectuee)
                        Cette étape commencera après la visite technique.
                    @elseif ($autorisationRequise)
                        Une autorisation de passage sur terrain privé est requise.
                    @else
                        Votre dossier est en attente de calcul du devis.
                    @endif
                </p>

            </div>



            {{-- ÉTAPE 4 --}}
            {{-- <div class="cycle-etape avenir">

                <div class="etape-icone">▤</div>

                <div class="etape-ligne">
                    <span>Étape 4</span>
                    <span class="etape-badge">À venir</span>
                </div>

                <h3>Signature & Travaux</h3>

                <p>
                    Validation du devis et planification des travaux
                    de raccordement.
                </p>

            </div>


            {{-- ÉTAPE 5 --}}
            {{-- <div class="cycle-etape avenir">

                <div class="etape-icone">ϟ</div>

                <div class="etape-ligne">
                    <span>Étape 5</span>
                    <span class="etape-badge">À venir</span>
                </div>

                <h3>Mise en Service</h3>

                <p>
                    Préparation de la mise en service et installation
                    du compteur électrique.
                </p>

            </div> --}}

        </div>
    </div>


    @php
        $documentsDisponibles = [
            'photo_identite' => [
                'titre' => "Photo d'identité",
                'description' => "Nouvelle photo d'identité du demandeur.",
            ],
            'justificatif_domicile' => [
                'titre' => 'Justificatif de domicile / résidence',
                'description' => 'Facture récente ou document justifiant le domicile.',
            ],
            'piece_identite' => [
                'titre' => "Pièce d'identité (CIN / Passeport)",
                'description' => "Copie recto-verso de la pièce d'identité.",
            ],
            'demande_signee' => [
                'titre' => 'Demande de branchement signée',
                'description' => 'Nouvelle demande signée et complétée.',
            ],
            'autorisation_passage' => [
                'titre' => 'Autorisation de passage / convention',
                'description' => 'Accord signé du propriétaire du terrain.',
            ],
            'photos_terrain' => [
                'titre' => 'Photos du terrain',
                'description' => "Vues d'ensemble du terrain et des abords techniques.",
            ],
        ];

        $documentsDemandes = collect($dossier->documents_a_modifier ?? [])
            ->filter(fn($type) => isset($documentsDisponibles[$type]))
            ->values();
    @endphp

    <div class="depot-document">

        {{-- EN-TÊTE --}}
        <div class="depot-header">
            <span class="depot-surtitre">ESPACE DE RÉGULARISATION</span>

            <div class="depot-header-ligne">
                <h2>Déposer le document rectificatif</h2>
                <span class="depot-format">Format accepté : PDF, JPG (Max 15 Mo)</span>
            </div>

            <p>
                Ce téléversement sera associé automatiquement à votre dossier
                <strong>{{ $dossier->NumDossier }}</strong>.
            </p>
        </div>

        @if ($dossier->modification_autorisee && $documentsDemandes->isNotEmpty())

            {{-- FORMULAIRE UNIQUE --}}
            <form action="{{ route('dossier.modification') }}" method="POST" enctype="multipart/form-data"
                id="formDepotDocument">

                @csrf

                <div class="depot-section-titre">
                    <span>▣ Type de document à joindre :</span>
                    <span class="depot-choix-info">
                        Documents demandés par votre instructeur
                    </span>
                </div>

                {{-- DOCUMENTS SÉLECTIONNÉS PAR L'ADMIN --}}


                <div class="depot-types">

                    @foreach ($documentsDemandes as $index => $type)
                        <label class="depot-type {{ $index === 0 ? 'selected' : '' }}">

                            <input type="radio" name="type_document" value="{{ $type }}"
                                {{ $index === 0 ? 'checked' : '' }} required>

                            <span class="type-contenu">
                                <strong>
                                    {{ $documentsDisponibles[$type]['titre'] }}
                                </strong>

                                <small>
                                    {{ $documentsDisponibles[$type]['description'] }}
                                </small>
                            </span>

                            <span class="type-requis">À modifier</span>

                        </label>
                    @endforeach

                </div>


                {{-- ZONE DE DÉPÔT --}}
                <label class="depot-zone" id="depotZone" for="fichierDocument">

                    <input type="file" name="fichier" id="fichierDocument" accept=".pdf,.jpg,.jpeg,.png" required>

                    <span class="depot-icone">☁</span>

                    <strong id="depotTexte">
                        Glissez-déposez le document sélectionné
                        ou parcourez vos fichiers
                    </strong>

                    <small id="depotNomFichier">
                        Sélectionnez le fichier correspondant au document demandé.
                    </small>

                </label>

                @error('fichier')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                @error('type_document')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                {{-- SÉCURITÉ --}}
                <div class="depot-securite">
                    <span class="securite-icone">♧</span>

                    <div>
                        <strong>Traçabilité et horodatage</strong>

                        <p>
                            Dès le dépôt, votre instructeur pourra consulter
                            le document rectificatif associé à votre dossier.
                        </p>
                    </div>
                </div>

                <button type="submit" class="depot-submit">
                    Envoyer le document rectificatif
                </button>

            </form>
        @else
            {{-- FORMULAIRE VERROUILLÉ --}}
            <div class="depot-verrouille">

                <div class="depot-verrouille-icone">
                    <i class="fa-solid fa-lock"></i>
                </div>

                <h3>Modification temporairement indisponible</h3>

                <p>
                    Votre dossier ne nécessite actuellement aucune modification.
                    Vous pourrez déposer des documents lorsque votre instructeur
                    vous aura envoyé une notification de régularisation.
                </p>

                <span class="depot-verrouille-statut">
                    <i class="fa-solid fa-shield-halved"></i>
                    Dépôt de documents verrouillé
                </span>

            </div>

        @endif

    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const input = document.getElementById('fichierDocument');
            const zone = document.getElementById('depotZone');
            const nomFichier = document.getElementById('depotNomFichier');
            const texteDepot = document.getElementById('depotTexte');

            const types = document.querySelectorAll(
                '.depot-types input[name="type_document"]'
            );

            if (!input || !zone) {
                return;
            }

            // 1. Sélection du document à régulariser
            types.forEach(function(radio) {

                radio.addEventListener('change', function() {

                    document.querySelectorAll('.depot-type').forEach(function(label) {
                        label.classList.remove('selected');
                    });

                    radio.closest('.depot-type').classList.add('selected');

                    // Adapter le texte selon le document choisi
                    if (texteDepot) {
                        const titre = radio.closest('.depot-type')
                            .querySelector('.type-contenu strong');

                        texteDepot.textContent =
                            'Déposez votre nouveau document : ' + titre.textContent.trim();
                    }

                });

            });

            // 2. Affichage du nom du fichier
            input.addEventListener('change', function() {

                if (this.files.length > 0) {
                    nomFichier.textContent = this.files[0].name;
                    zone.classList.add('fichier-selectionne');
                }

            });

            // 3. Glisser-déposer
            ['dragenter', 'dragover'].forEach(function(eventName) {

                zone.addEventListener(eventName, function(event) {
                    event.preventDefault();
                    zone.classList.add('zone-active');
                });

            });

            ['dragleave', 'drop'].forEach(function(eventName) {

                zone.addEventListener(eventName, function(event) {
                    event.preventDefault();
                    zone.classList.remove('zone-active');
                });

            });

            zone.addEventListener('drop', function(event) {

                if (event.dataTransfer.files.length > 0) {
                    input.files = event.dataTransfer.files;
                    input.dispatchEvent(new Event('change'));
                }

            });

        });
    </script>

    {{-- JOURNAL DES EVENEMENTS --}}
    <div class="journal-evenements">

        {{-- En-tête --}}
        <div class="journal-header">
            <h2>Journal des événements & Traçabilité</h2>

            <span class="journal-temps-reel">
                <span class="temps-reel-point"></span>
                Temps réel
            </span>
        </div>

        {{-- Timeline --}}
        <div class="journal-timeline">

            @php
                $icones = [
                    'alerte' => '▣',
                    'technique' => '▤',
                    'affectation' => '♙',
                    'validation' => '✓',
                ];
            @endphp

            @forelse($evenements as $evenement)
                <div class="journal-item">

                    <div class="journal-icon icon-{{ $evenement->type }}">
                        <span>{{ $icones[$evenement->type] ?? '•' }}</span>
                    </div>

                    <div class="journal-contenu">

                        <div class="journal-titre-ligne">
                            <h3>{{ $evenement->titre }}</h3>

                            <span class="journal-date">
                                {{ $evenement->created_at->locale('fr')->translatedFormat('d M Y, à H:i') }}
                            </span>
                        </div>

                        <p>{{ $evenement->description }}</p>

                        @if ($evenement->acteur)
                            <p>Acteur : {{ $evenement->acteur }}</p>
                        @endif

                    </div>

                </div>

            @empty

                <div class="journal-item">
                    <div class="journal-contenu">
                        <h3>Aucun événement pour le moment</h3>
                        <p>
                            Les actions effectuées sur votre dossier
                            apparaîtront ici automatiquement.
                        </p>
                    </div>
                </div>
            @endforelse

        </div>
    </div>


    {{-- Estimation MAT ET dEVIS --}}

    <div class="panneau-devis">

        {{-- 1. Paramètres techniques --}}

        @php
            $mesure = $dossier->mesures->sortByDesc('date')->first();
        @endphp

        <section class="parametres-techniques">

            <div class="parametres-header">
                <h3>Paramètres techniques</h3>
                <span class="parametres-icone">☷</span>
            </div>

            @if ($mesure)
                <div class="parametre-ligne">
                    <span>Numéro de mesure</span>
                    <strong>{{ $mesure->NumMesure }}</strong>
                </div>

                <div class="parametre-ligne">
                    <span>Longueur mesurée</span>
                    <strong>{{ $mesure->longueur }} mètres</strong>
                </div>

                <div class="parametre-ligne">
                    <span>Autorisation</span>
                    <strong>
                        {{ $mesure->autorisation }}
                    </strong>
                </div>
            @else
                <div class="mesure-attente">
                    <span><img src="/public/photos/Attente.png" alt=""></span>
                    <strong>Prise de mesure en attente</strong>
                    <p>
                        Ces informations seront disponibles après
                        la prise de mesure sur le terrain.
                    </p>
                </div>
            @endif

        </section>



        {{-- 2. Contact instructeur --}}
        <section class="contact-instructeur">

            <a href="{{ route('devis') }}" class="contact-question">
                <span>▣</span>
                Poser une question à l'instructeur
            </a>

            <a href="tel:0240000018" class="contact-telephone">
                <span>☎</span>
                Ligne directe : 02 40 ** ** 18
            </a>

        </section>


        {{-- 3. Estimation du devis --}}

        @php
            $mesure = $dossier->mesures->sortByDesc('date')->first();

            $dossierValide = strtolower(trim($dossier->statut ?? '')) === 'valide';

            $estimationDisponible = $mesure && $dossierValide;
        @endphp

        <section class="estimation-card">

            <div class="estimation-header">
                <span>ESTIMATION INDICATIVE</span>
                <span class="estimation-icone">▦</span>
            </div>

            @if ($estimationDisponible)
                <div class="estimation-prix">
                    Estimation en cours
                </div>

                <div class="estimation-details">
                    Mesure effectuée et dossier validé
                </div>

                <p class="estimation-description">
                    Votre dossier a été mesuré et validé.
                    Le montant estimatif sera communiqué après
                    l'établissement de votre estimation par un employé.
                </p>
            @else
                <div class="estimation-prix">
                    En attente
                </div>

                <div class="estimation-details">
                    Estimation non disponible pour le moment
                </div>

                <p class="estimation-description">
                    L'estimation indicative sera disponible après
                    la prise de mesure sur le terrain et la validation
                    de votre dossier par un employé.
                </p>
            @endif

        </section>


    </div>
</div>
