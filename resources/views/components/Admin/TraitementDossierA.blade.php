{{--
    Composant Blade : dossier-instruction
    Utilisation : <x-dossier-instruction />
    Dépendances : Material Symbols + Google Fonts (chargés ci-dessous), CSS pur : public/css/TraitementDossierA.css
--}}
@props(['dossier', 'mesure' => null])
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Plus+Jakarta+Sans:wght@100..900&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/TraitementDossierA.css') }}">

<aside id="vr-sidebar">
    <div class="vr-sidebar__top">
        <div class="vr-brand">
            <img class="vr-brand__logo" alt="Logo VoltaRéseau Bleu & Orange"
                src="https://lh3.googleusercontent.com/aida/AEtjO1WpgRULcquGjhMFPox54PpJfpQ6Jx4LuNxgL8TwLV_jYeGoMjzOFiJDiMlYU6rb6E2MbcCfvP9pzImSy1iXSwmmizabeQIg2JtjdI3ztnWSq4EbEsAaKDD2weXH1V6FQPmuZekAMd55IT5uoF8dwvOYKiNi9ANWfG31zvqEG5b8QQ-YkuXG76iMuQcHbZ40VdtuDvmO_IE47tQfofs74jplsRvIcJm2mP5m2oOkKFuXgfnsvyk20BY6SPA" />
            <div class="vr-brand__text">
                <span class="vr-brand__name">VoltaRéseau</span>
                <span class="vr-brand__sub">Poste d'Instruction</span>
            </div>
        </div>
        <div class="vr-portal">
            <div class="vr-portal__inner">
                <span class="vr-portal__dot"></span>
                <span class="vr-portal__label">Portail Ingénierie & Admin</span>
            </div>
        </div>

    </div>

    <div class="vr-sidebar__bottom">
        <div class="vr-user">
            <div class="vr-user__info">
                <img class="vr-avatar" alt="Profile"
                    src="https://lh3.googleusercontent.com/aida/AEtjO1WcYRmghDZ0SCqvLZSVnAE8ZmbnFL1sqVeSQM_TPhrvhGJb27knXdjq91--pgeAVrt8lq-pDTgS7mHhubSHAJpLpx0MS1NS_OczxtmCfROY5zQOgFSLMk5Nz0hp98eWDIlSooLTnv0lKlt9OM20cKTnNlCGwG3znBLFIlTtegTp0TpE_dC8bwOubD_PTMmtQjhNtfyXJHKFB0h_EjNy4-YC5Ew2VD7MO8C7UIzccbkKNWatlsygMz_jHw" />
                <div class="vr-user__text">
                    <span class="vr-user__name">Agent ADMIN</span>
                    <span class="vr-user__role">Pôle Raccordement</span>
                </div>
            </div>
            <a class="vr-user__logout" data-path="portail-connexion" href="#" title="Se déconnecter">
                <span class="material-symbols-outlined">power_settings_new</span>
            </a>
        </div>
    </div>
</aside>

<div class="vr-main-wrapper">
    <header id="vr-header">
        <div class="vr-header__left">
            <span class="vr-status-label">
                <span class="vr-status-dot"></span>Réseau National RTE/Enedis • Synchronisé
            </span>
        </div>
        <div class="vr-header__right">

            <div class="vr-divider"></div>
            <button class="vr-icon-btn">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <img class="vr-avatar" alt="Profile"
                src="https://lh3.googleusercontent.com/aida/AEtjO1WcYRmghDZ0SCqvLZSVnAE8ZmbnFL1sqVeSQM_TPhrvhGJb27knXdjq91--pgeAVrt8lq-pDTgS7mHhubSHAJpLpx0MS1NS_OczxtmCfROY5zQOgFSLMk5Nz0hp98eWDIlSooLTnv0lKlt9OM20cKTnNlCGwG3znBLFIlTtegTp0TpE_dC8bwOubD_PTMmtQjhNtfyXJHKFB0h_EjNy4-YC5Ew2VD7MO8C7UIzccbkKNWatlsygMz_jHw" />
        </div>
    </header>

    <main class="vr-main">
        <div class="vr-page">

            {{-- Super-Header & Dossier Summary Banner --}}
            <div class="vr-hero">
                <div class="vr-hero__glow vr-hero__glow--a"></div>
                <div class="vr-hero__glow vr-hero__glow--b"></div>

                <div class="vr-hero__inner">

                    <div class="vr-hero__main">

                        <div class="vr-hero__tags">

                            <span class="vr-tag">
                                Branchement neuf eau
                            </span>

                            <span class="vr-tag vr-tag--phase">
                                <span class="vr-pulse"></span>
                                Instruction du dossier
                            </span>

                            <span class="vr-hero__date">
                                Soumis le
                                {{ $dossier->created_at ? $dossier->created_at->format('d/m/Y') : 'Date inconnue' }}
                            </span>

                        </div>

                        <h1 class="vr-hero__title">

                            <span>
                                Dossier #{{ $dossier->NumDossier }}
                            </span>

                            <span class="vr-hero__sep">|</span>

                            <span class="vr-hero__client">
                                {{ $dossier->Nom }}
                            </span>

                        </h1>

                        <p class="vr-hero__addr">

                            <span class="material-symbols-outlined">
                                location_on
                            </span>

                            {{ $mesure && $mesure->adresse_localisation
                                ? $mesure->adresse_localisation
                                : 'Localisation du terrain en attente de renseignement' }}

                        </p>

                    </div>

                    {{-- Action Chips Quick KPI --}}
                    <div class="vr-kpis">

                        <div class="vr-kpi">

                            <span class="vr-kpi__label">
                                Référence du dossier
                            </span>

                            <span class="vr-kpi__value">
                                {{ $dossier->NumDossier }}
                            </span>

                        </div>

                        <div class="vr-kpi">

                            <span class="vr-kpi__label">
                                Type de demande
                            </span>

                            <span class="vr-kpi__value vr-kpi__value--accent">
                                Branchement neuf eau
                            </span>

                        </div>

                    </div>

                </div>
            </div>

            <!-- Stepper Workflow Ribbon -->
            @php
                // L'expertise terrain est considérée disponible
                // lorsqu'une mesure existe pour ce dossier.
                $expertiseTerminee = $mesure !== null;

                // La phase d'instruction commence après l'expertise.
                $instructionActive = $expertiseTerminee;
            @endphp

            <div class="vr-stepper">

                {{-- ÉTAPE 1 : DÉPÔT INITIAL --}}
                <div class="vr-step vr-step--first vr-step--done">

                    <div class="vr-step__badge">
                        <span class="material-symbols-outlined">check</span>
                    </div>

                    <div class="vr-step__txt">
                        <span class="vr-step__title">
                            1. Dépôt initial
                        </span>

                        <span class="vr-step__sub">
                            Dossier enregistré
                        </span>
                    </div>

                </div>

                <div class="vr-step-line vr-step-line--done"></div>


                {{-- ÉTAPE 2 : EXPERTISE TERRAIN --}}
                <div class="vr-step
        {{ $expertiseTerminee ? 'vr-step--done' : 'vr-step--active' }}">

                    <div class="vr-step__badge">

                        @if ($expertiseTerminee)
                            <span class="material-symbols-outlined">check</span>
                        @else
                            <span class="material-symbols-outlined">location_on</span>
                        @endif

                    </div>

                    <div class="vr-step__txt">

                        <span class="vr-step__title">
                            2. Expertise terrain
                        </span>

                        <span class="vr-step__sub">
                            {{ $expertiseTerminee ? 'Mesure renseignée' : 'En attente de mesure terrain' }}
                        </span>

                    </div>

                </div>

                <div class="vr-step-line
        {{ $expertiseTerminee ? 'vr-step-line--done' : '' }}">
                </div>


                {{-- ÉTAPE 3 : INSTRUCTION & DEVIS --}}
                <div class="vr-step
        {{ $instructionActive ? 'vr-step--active' : 'vr-step--todo' }}">

                    <div class="vr-step__badge">

                        @if ($instructionActive)
                            <span class="material-symbols-outlined">water_drop</span>
                        @else
                            <span>3</span>
                        @endif

                    </div>

                    <div class="vr-step__txt">

                        <span class="vr-step__title">
                            3. Instruction & devis
                        </span>

                        <span class="vr-step__sub">
                            {{ $instructionActive ? 'Instruction en cours' : 'En attente de l’expertise terrain' }}
                        </span>

                    </div>

                </div>

                <div class="vr-step-line"></div>


                {{-- ÉTAPE 4 : SIGNATURE & TRAVAUX --}}
                <div class="vr-step vr-step--todo">

                    <div class="vr-step__badge">
                        4
                    </div>

                    <div class="vr-step__txt">

                        <span class="vr-step__title">
                            4. Signature & travaux
                        </span>

                        <span class="vr-step__sub">
                            En attente du devis et de l'accord
                        </span>

                    </div>

                </div>

            </div>
            <!-- Operational Grid: 3 Pillars of Control -->
            <div class="vr-grid">
                <!-- COLONNE 1 : Dossier Client & Pièces Justificatives -->
                <div class="vr-col">
                    <div class="vr-card">

                        <div class="vr-card__head">
                            <div class="vr-card__title">
                                <span class="material-symbols-outlined">inventory_2</span>
                                <h2>Dossier & Pièces Justificatives</h2>
                            </div>

                            <span class="vr-chip">
                                3 pièces déposées
                            </span>
                        </div>

                        <p class="vr-card__intro">
                            Vérification des pièces justificatives requises
                            pour la demande de branchement neuf en eau.
                        </p>

                        <div class="vr-docs">

                            {{-- DOCUMENT 1 : DEMANDE MANUSCRITE --}}
                            <div class="vr-doc">

                                <div class="vr-doc__top">
                                    <div class="vr-doc__left">

                                        <span class="vr-doc__icon">
                                            <span class="material-symbols-outlined">
                                                assignment
                                            </span>
                                        </span>

                                        <div class="vr-doc__meta">

                                            <span class="vr-doc__name">
                                                Demande de branchement signée
                                            </span>

                                            <span class="vr-doc__sub">
                                                Demande manuscrite du client
                                            </span>

                                            <span class="vr-doc__date">
                                                Déposé le
                                                {{ $dossier->created_at ? $dossier->created_at->format('d/m/Y') : 'Date inconnue' }}
                                            </span>

                                        </div>
                                    </div>

                                    <span class="vr-badge">
                                        <span class="material-symbols-outlined">
                                            description
                                        </span>
                                        Déposée
                                    </span>
                                </div>

                                <div class="vr-doc__bottom">

                                    <span class="vr-doc__size">
                                        Document du dossier
                                    </span>

                                    @if ($dossier->Dmd_img)
                                        <a href="{{ Storage::url($dossier->Dmd_img) }}" target="_blank"
                                            class="vr-link-btn">
                                            <span class="material-symbols-outlined">
                                                visibility
                                            </span>
                                            Consulter
                                        </a>
                                    @else
                                        <span>Document indisponible</span>
                                    @endif

                                </div>
                            </div>


                            {{-- DOCUMENT 2 : JUSTIFICATIF DE DOMICILE --}}
                            <div class="vr-doc">

                                <div class="vr-doc__top">
                                    <div class="vr-doc__left">

                                        <span class="vr-doc__icon">
                                            <span class="material-symbols-outlined">
                                                home
                                            </span>
                                        </span>

                                        <div class="vr-doc__meta">

                                            <span class="vr-doc__name">
                                                Justificatif de domicile
                                            </span>

                                            <span class="vr-doc__sub">
                                                Justification de la résidence du demandeur
                                            </span>

                                            <span class="vr-doc__date">
                                                Déposé lors de la demande
                                            </span>

                                        </div>
                                    </div>

                                    <span class="vr-badge">
                                        <span class="material-symbols-outlined">
                                            description
                                        </span>
                                        Déposé
                                    </span>
                                </div>

                                <div class="vr-doc__bottom">

                                    <span class="vr-doc__size">
                                        Document du dossier
                                    </span>

                                    @if ($dossier->residence_img)
                                        <a href="{{ Storage::url($dossier->residence_img) }}" target="_blank"
                                            class="vr-link-btn">
                                            <span class="material-symbols-outlined">
                                                visibility
                                            </span>
                                            Consulter
                                        </a>
                                    @else
                                        <span>Document indisponible</span>
                                    @endif

                                </div>
                            </div>


                            {{-- DOCUMENT 3 : CIN --}}
                            <div class="vr-doc">

                                <div class="vr-doc__top">
                                    <div class="vr-doc__left">

                                        <span class="vr-doc__icon">
                                            <span class="material-symbols-outlined">
                                                badge
                                            </span>
                                        </span>

                                        <div class="vr-doc__meta">

                                            <span class="vr-doc__name">
                                                Pièce d'identité (CIN)
                                            </span>

                                            <span class="vr-doc__sub">
                                                Identité du demandeur :
                                                {{ $dossier->Nom }}
                                            </span>

                                            <span class="vr-doc__date">
                                                Copie de la pièce d'identité déposée
                                            </span>

                                        </div>
                                    </div>

                                    <span class="vr-badge">
                                        <span class="material-symbols-outlined">
                                            description
                                        </span>
                                        Déposée
                                    </span>
                                </div>

                                <div class="vr-doc__bottom">

                                    <span class="vr-doc__size">
                                        Document du dossier
                                    </span>

                                    @if ($dossier->cin_document)
                                        <a href="{{ Storage::url($dossier->cin_document) }}" target="_blank"
                                            class="vr-link-btn">
                                            <span class="material-symbols-outlined">
                                                visibility
                                            </span>
                                            Consulter
                                        </a>
                                    @else
                                        <span>Document indisponible</span>
                                    @endif

                                </div>
                            </div>

                        </div>


                        {{-- PROFIL DU DEMANDEUR --}}
                        <div class="vr-contact">

                            <div class="vr-contact__head">
                                <span class="material-symbols-outlined">
                                    account_box
                                </span>

                                <span>
                                    Contact du demandeur
                                </span>
                            </div>

                            <div class="vr-contact__grid">

                                <span>Téléphone :</span>

                                <span class="vr-contact__phone">
                                    {{ $dossier->telephone ?? 'Non renseigné' }}
                                </span>

                                <span>Courriel :</span>

                                <span>
                                    {{ $dossier->Mail ?? 'Non renseigné' }}
                                </span>

                                <span>Statut du demandeur :</span>

                                <span>
                                    {{ $dossier->statut_demandeur ?? 'Non renseigné' }}
                                </span>

                            </div>

                        </div>

                    </div>
                </div>

                <!-- COLONNE 2 : Relevé Maître Mesure -->
                <div class="vr-col">

                    <div class="vr-card">

                        {{-- EN-TÊTE --}}
                        <div class="vr-card__head">

                            <div class="vr-card__title">
                                <span class="material-symbols-outlined">
                                    straighten
                                </span>

                                <h2>Relevé Maître Mesure</h2>
                            </div>

                            <span class="vr-chip vr-chip--ref">
                                Réf:
                                {{ $mesure ? $mesure->NumMesure : 'En attente' }}
                            </span>

                        </div>


                        {{-- DISTANCE --}}
                        <div class="vr-metrics">

                            <div class="vr-metric">

                                <span class="vr-metric__label">
                                    Distance Réseau-Terrain
                                </span>

                                <div class="vr-metric__value">

                                    <span class="vr-metric__num">
                                        {{ $mesure && $mesure->longueur !== null ? $mesure->longueur : '--' }}
                                    </span>

                                    <span class="vr-metric__unit">
                                        mètres
                                    </span>

                                </div>

                            </div>

                        </div>
                        {{-- CHANGEMENTS DE DIRECTION --}}
                        <div class="vr-metrics">

                            <div class="vr-metric">
                                <span class="vr-metric__label">
                                    Nombre de changements de direction
                                </span>

                                <div class="vr-metric__value">
                                    <span class="vr-metric__num">
                                        {{ $mesure ? $mesure->nombre_changements_direction : '--' }}
                                    </span>

                                    <span class="vr-metric__unit">
                                        changements
                                    </span>
                                </div>
                            </div>

                        </div>

                        {{-- CHANGEMENTS DE DIAMÈTRE --}}
                        <div class="vr-metrics">

                            <div class="vr-metric">

                                <span class="vr-metric__label">
                                    Nombre de changements de diamètre
                                </span>

                                <div class="vr-metric__value">

                                    <span class="vr-metric__num">
                                        {{ $mesure ? $mesure->nombre_changements_diametre : '--' }}
                                    </span>

                                    <span class="vr-metric__unit">
                                        changements
                                    </span>

                                </div>

                            </div>

                        </div>

                        {{-- AUTORISATION DE PASSAGE --}}
                        <div class="vr-servitude">

                            <span class="vr-servitude__icon">
                                <span class="material-symbols-outlined">
                                    handshake
                                </span>
                            </span>

                            <div class="vr-servitude__body">

                                <div class="vr-servitude__row">

                                    <span class="vr-servitude__title">
                                        Autorisation de passage
                                    </span>

                                    <span class="vr-badge">

                                        {{ $mesure && $mesure->autorisation ? $mesure->autorisation : 'En attente' }}

                                    </span>

                                </div>


                                {{-- DESCRIPTION --}}
                                <p class="vr-servitude__text">

                                    @if ($mesure && strtolower(trim($mesure->autorisation)) === 'utile')
                                        Une autorisation de passage est nécessaire
                                        pour la réalisation du branchement.
                                    @elseif($mesure && strtolower(trim($mesure->autorisation)) === 'inutile')
                                        Aucune autorisation de passage n'est nécessaire
                                        selon le relevé terrain.
                                    @else
                                        La nécessité d'une autorisation de passage
                                        n'a pas encore été renseignée.
                                    @endif

                                </p>


                                {{-- MÉTADONNÉES --}}
                                <div class="vr-servitude__meta">

                                    <span>

                                        @if ($dossier->autorisation_img)
                                            Document déposé
                                        @else
                                            Aucun document déposé
                                        @endif

                                    </span>

                                    @if ($mesure && $mesure->date)
                                        <span>
                                            Relevé :
                                            {{ \Carbon\Carbon::parse($mesure->date)->format('d/m/Y') }}
                                        </span>
                                    @endif

                                </div>


                                {{-- BOUTON CONSULTER --}}
                                @if ($dossier->autorisation_img)
                                    <div class="vr-doc__bottom">

                                        <a href="{{ \Illuminate\Support\Facades\Storage::url($dossier->autorisation_img) }}"
                                            target="_blank" class="vr-link-btn">

                                            <span class="material-symbols-outlined">
                                                visibility
                                            </span>

                                            Consulter l'autorisation

                                        </a>

                                    </div>
                                @endif

                            </div>

                        </div>


                        {{-- LOCALISATION GOOGLE MAPS --}}
                        <div class="vr-map">

                            <div class="vr-map-top">

                                <span>
                                    Localisation du terrain
                                </span>

                                <span>

                                    {{ $mesure && $mesure->latitude !== null && $mesure->longitude !== null ? 'Localisée' : 'En attente' }}

                                </span>

                            </div>


                            {{-- SI LES COORDONNÉES EXISTENT --}}
                            @if ($mesure && $mesure->latitude !== null && $mesure->longitude !== null)
                                <div style="width:100%; height:250px; overflow:hidden;">

                                    <iframe width="100%" height="100%" style="border:0;" loading="lazy"
                                        allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                                        src="https://maps.google.com/maps?q={{ $mesure->latitude }},{{ $mesure->longitude }}&z=17&output=embed">
                                    </iframe>

                                </div>
                            @else
                                {{-- SI LES COORDONNÉES SONT ABSENTES --}}
                                <div
                                    style="min-height:180px; display:flex; align-items:center; justify-content:center; text-align:center;">

                                    <p>

                                        <span class="material-symbols-outlined">
                                            location_on
                                        </span>

                                        <br>

                                        La localisation sera disponible
                                        après l'enregistrement des coordonnées terrain.

                                    </p>

                                </div>
                            @endif


                            {{-- LÉGENDE --}}
                            <div class="vr-map-legend">

                                <span>

                                    Localisation :

                                    {{ $mesure && $mesure->latitude !== null && $mesure->longitude !== null ? 'Renseignée' : 'Non renseignée' }}

                                </span>

                                <strong>

                                    {{ $mesure && $mesure->latitude !== null && $mesure->longitude !== null ? 'Disponible' : 'En attente' }}

                                </strong>

                            </div>

                        </div>
                        {{-- PLAN TECHNIQUE DU BRANCHEMENT --}}
                        <div class="vr-servitude">

                            <span class="vr-servitude__icon">
                                <span class="material-symbols-outlined">
                                    architecture
                                </span>
                            </span>

                            <div class="vr-servitude__body">

                                <div class="vr-servitude__row">
                                    <span class="vr-servitude__title">
                                        Plan technique du branchement
                                    </span>

                                    <span class="vr-badge">
                                        {{ $mesure && $mesure->plan_image ? 'Disponible' : 'En attente' }}
                                    </span>
                                </div>

                                <p class="vr-servitude__text">
                                    @if ($mesure && $mesure->plan_image)
                                        Le maître mesure a enregistré un plan technique
                                        du parcours de branchement.
                                    @else
                                        Aucun plan technique n'a encore été enregistré.
                                    @endif
                                </p>

                                @if ($mesure && $mesure->plan_image)
                                    <div class="vr-doc__bottom">

                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($mesure->plan_image) }}"
                                            target="_blank" rel="noopener noreferrer" class="vr-link-btn">
                                            <span class="material-symbols-outlined">
                                                visibility
                                            </span>

                                            Consulter le plan technique
                                        </a>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>
                </div>

                <!-- COLONNE 3 : Calculateur & Devis -->


                @php
                    $mesureDisponible = isset($mesure) && $mesure !== null;

                    $longueur = $mesureDisponible ? (float) ($mesure->longueur ?? 0) : 0;
                    $changementsDirection = $mesureDisponible ? (int) ($mesure->nombre_changements_direction ?? 0) : 0;
                    $changementsDiametre = $mesureDisponible ? (int) ($mesure->nombre_changements_diametre ?? 0) : 0;

                    $articles = [
                        [
                            'nom' => 'Bouche à clé tête ronde',
                            'detail' => '1 unité par branchement',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 144370,
                        ],
                        [
                            'nom' => 'Compteur d’eau',
                            'detail' => 'Fourni gratuitement par la JIRAMA',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 0,
                        ],
                        [
                            'nom' => 'Pose du compteur d’eau',
                            'detail' => '1 pose par compteur',
                            'quantite' => 1,
                            'unite' => 'pose',
                            'pu' => 6821,
                        ],
                        [
                            'nom' => 'Niche compteur classique',
                            'detail' => '1 unité par compteur',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 13894,
                        ],
                        [
                            'nom' => 'Coude 1/4 Galva FF 26×34',
                            'detail' => 'Selon le nombre de changements de direction',
                            'quantite' => $changementsDirection,
                            'unite' => 'unité',
                            'pu' => 996,
                        ],
                        [
                            'nom' => 'Réduction Galva FF 26/15',
                            'detail' => 'Selon le nombre de changements de diamètre',
                            'quantite' => $changementsDiametre,
                            'unite' => 'unité',
                            'pu' => 996,
                        ],
                        [
                            'nom' => 'Robinet d’arrêt DN 15',
                            'detail' => '1 unité par compteur',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 851,
                        ],
                        [
                            'nom' => 'Mamelon fileté droit 1521 Galva',
                            'detail' => '1 unité par branchement',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 851,
                        ],
                        [
                            'nom' => 'Colle PVC en tube 125 MG',
                            'detail' => 'Fournie par la JIRAMA — aucun frais de pose facturé',
                            'quantite' => 1,
                            'unite' => 'tube',
                            'pu' => 0,
                        ],
                        [
                            'nom' => 'Béton pour butée et calage',
                            'detail' => '0,02 m³ par branchement',
                            'quantite' => 0.02,
                            'unite' => 'm³',
                            'pu' => 95223,
                        ],
                        [
                            'nom' => 'Tuyau PVC 16 bars DN 32',
                            'detail' => 'Longueur mesurée + 10 % de marge',
                            'quantite' => round($longueur * 1.1, 2),
                            'unite' => 'mètre',
                            'pu' => 5278,
                        ],
                        [
                            'nom' => 'Robinet PC 25',
                            'detail' => '1 unité par compteur',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 6005,
                        ],
                        [
                            'nom' => 'Collier GB/PVC 63',
                            'detail' => '1 unité par compteur',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 5755,
                        ],
                        [
                            'nom' => 'Tuyau Galva 26×34',
                            'detail' => '1 unité par compteur',
                            'quantite' => 1,
                            'unite' => 'unité',
                            'pu' => 2304,
                        ],
                    ];

                    $totalHT = 0;

                    foreach ($articles as &$article) {
                        $article['total'] = $article['quantite'] * $article['pu'];
                        $totalHT += $article['total'];
                    }
                    unset($article);

                    $tva = $totalHT * 0.2;
                    $totalTTC = $totalHT + $tva;
                @endphp

                <div class="vr-col">
                    <div class="vr-card">

                        {{-- EN-TÊTE --}}
                        <div class="vr-card__head">
                            <div class="vr-card__title">
                                <span class="material-symbols-outlined">calculate</span>
                                <h2>Calculateur & Devis Branchement Eau</h2>
                            </div>

                            <span class="vr-chip vr-chip--blue">Barème JIRAMA</span>
                        </div>

                        <p class="vr-card__intro">
                            Estimation des frais de main-d’œuvre selon le barème JIRAMA.
                            Les matériaux restent à la charge du client, sauf le compteur
                            d’eau fourni par la JIRAMA.
                        </p>

                        @if (!$mesureDisponible)

                            <div class="vr-servitude">
                                <div class="vr-servitude__body">
                                    <div class="vr-servitude__row">
                                        <span class="vr-servitude__title">
                                            Calcul du devis
                                        </span>
                                        <span class="vr-badge">En attente</span>
                                    </div>

                                    <p class="vr-servitude__text">
                                        Le devis sera disponible après l'enregistrement
                                        du relevé du maître mesure.
                                    </p>
                                </div>
                            </div>
                        @else
                            {{-- INFORMATIONS DU RELEVÉ --}}
                            <div class="vr-metrics">

                                <div class="vr-metric">
                                    <span class="vr-metric__label">Longueur mesurée</span>
                                    <div class="vr-metric__value">
                                        <span class="vr-metric__num">
                                            {{ number_format($longueur, 2, ',', ' ') }}
                                        </span>
                                        <span class="vr-metric__unit">mètres</span>
                                    </div>
                                </div>

                                <div class="vr-metric">
                                    <span class="vr-metric__label">PVC avec marge de 10 %</span>
                                    <div class="vr-metric__value">
                                        <span class="vr-metric__num">
                                            {{ number_format($longueur * 1.1, 2, ',', ' ') }}
                                        </span>
                                        <span class="vr-metric__unit">mètres</span>
                                    </div>
                                </div>

                            </div>

                            {{-- DÉTAIL DES ARTICLES --}}
                            <div class="vr-lines">

                                @foreach ($articles as $article)
                                    <div class="vr-line">

                                        <div class="vr-line__txt">

                                            <span class="vr-line__title">
                                                {{ $article['nom'] }}
                                            </span>

                                            <span class="vr-line__sub">
                                                {{ $article['detail'] }}
                                            </span>

                                            <span class="vr-line__sub">
                                                Quantité :
                                                {{ number_format($article['quantite'], 2, ',', ' ') }}
                                                {{ $article['unite'] }}
                                            </span>

                                            <span class="vr-line__sub">
                                                PU main-d’œuvre :
                                                {{ number_format($article['pu'], 0, ',', ' ') }} Ar
                                            </span>

                                        </div>

                                        <span class="vr-line__amount">
                                            {{ number_format($article['total'], 0, ',', ' ') }} Ar
                                        </span>

                                    </div>
                                @endforeach

                            </div>

                            {{-- RÉCAPITULATIF --}}
                            <div class="vr-subtotals">

                                <div class="vr-subtotals__row">
                                    <span>Total main-d’œuvre HT :</span>
                                    <strong>
                                        {{ number_format($totalHT, 0, ',', ' ') }} Ar
                                    </strong>
                                </div>

                                <div class="vr-subtotals__row">
                                    <span>TVA applicable (20 %) :</span>
                                    <strong>
                                        {{ number_format($tva, 0, ',', ' ') }} Ar
                                    </strong>
                                </div>

                            </div>

                            {{-- TOTAL TTC --}}
                            <div class="vr-total">

                                <span class="vr-total__label">
                                    Montant total estimatif à payer
                                </span>

                                <div class="vr-total__amount">
                                    {{ number_format($totalTTC, 0, ',', ' ') }}
                                    <span class="vr-total__cur">Ar TTC</span>
                                </div>

                            </div>

                        @endif

                    </div>
                </div>

            </div>

            <!-- Checklist de validation réglementaire & actions -->
            <div class="vr-checks">
                <div class="vr-checks__head">
                    <div class="vr-checks__title">
                        <span class="material-symbols-outlined">verified_user</span>
                        <h3>Contrôles de Sécurité & Conformité NF C 14-100</h3>
                    </div>
                    <span class="vr-checks__status">
                        <span class="vr-status-dot"></span> Audit automatisé franchi sans réserve bloquante
                    </span>
                </div>
                <div class="vr-checks__grid">
                    <label class="vr-check">
                        <input type="checkbox" checked />
                        <div class="vr-check__txt">
                            <span class="vr-check__title">Norme NF C 14-100</span>
                            <span class="vr-check__text">Liaison en domaine privé conforme aux prescriptions de
                                comptage limite.</span>
                        </div>
                    </label>
                    <label class="vr-check">
                        <input type="checkbox" checked />
                        <div class="vr-check__txt">
                            <span class="vr-check__title">Tension & Perturbation</span>
                            <span class="vr-check__text">Capacité d'accueil poste HTA vérifiée, impédance de boucle
                                conforme.</span>
                        </div>
                    </label>
                    <label class="vr-check vr-check--orange">
                        <input type="checkbox" checked />
                        <div class="vr-check__txt">
                            <span class="vr-check__title">Servitude Tranchée</span>
                            <span class="vr-check__text">Autorisation riveraine B-114 archivée et vérifiée au greffe
                                hypothécaire.</span>
                        </div>
                    </label>
                    <label class="vr-check vr-check--orange">
                        <input type="checkbox" checked />
                        <div class="vr-check__txt">
                            <span class="vr-check__title">Autorisation Voirie (DICT)</span>
                            <span class="vr-check__text">Emprise domaine public municipal enregistrée sous téléservice
                                Guichet Unique.</span>
                        </div>
                    </label>
                </div>
                <div class="vr-actions-bar">
                    <div class="vr-actions-note">
                        <span class="material-symbols-outlined">mark_email_read</span>
                        <span>Validation déclenchant l'envoi immédiat de la proposition technique par email
                            sécurisé.</span>
                    </div>
                    <div class="vr-action-buttons">
                        <button type="button" class="vr-btn vr-btn--danger" id="btn-refuse-dossier">
                            <span class="material-symbols-outlined">cancel</span>
                            Refuser la demande
                        </button>

                        {{-- FENÊTRE MODALE DE REFUS --}}
                        <div class="modal-refus" id="modal-refus-dossier">

                            <div class="modal-refus__contenu">

                                <div class="modal-refus__entete">
                                    <div>
                                        <span class="modal-refus__surtitre">TRAITEMENT DU DOSSIER</span>
                                        <h2>Refuser la demande</h2>
                                    </div>

                                    <button type="button" class="modal-refus__fermer" id="fermer-modal-refus">
                                        &times;
                                    </button>
                                </div>

                                <p class="modal-refus__description">
                                    Sélectionnez le motif justifiant le refus de cette demande
                                    de branchement.
                                </p>

                                <form action="{{ route('dossier.refuser', $dossier->NumDossier) }}" method="POST">

                                    @csrf

                                    <div class="modal-refus__motifs">

                                        <label class="modal-refus__option">
                                            <input type="radio" name="motif_refus" value="eloignement_reseau"
                                                required
                                                {{ old('motif_refus') === 'eloignement_reseau' ? 'checked' : '' }}>

                                            <span>
                                                <strong>Éloignement du réseau de distribution</strong>
                                                <small>
                                                    Le lieu de branchement est trop éloigné
                                                    du réseau de distribution existant.
                                                </small>
                                            </span>
                                        </label>

                                        <label class="modal-refus__option">
                                            <input type="radio" name="motif_refus" value="capacite_insuffisante"
                                                required
                                                {{ old('motif_refus') === 'capacite_insuffisante' ? 'checked' : '' }}>

                                            <span>
                                                <strong>Capacité insuffisante du réseau</strong>
                                                <small>
                                                    Le réseau existant ne dispose pas de la
                                                    capacité nécessaire pour ce branchement.
                                                </small>
                                            </span>
                                        </label>

                                    </div>

                                    @error('motif_refus')
                                        <p class="modal-refus__erreur">{{ $message }}</p>
                                    @enderror

                                    <div class="modal-refus__avertissement">
                                        <span class="material-symbols-outlined">warning</span>
                                        <p>
                                            Cette action entraînera le refus définitif
                                            de la demande et l'envoi d'un email au demandeur.
                                        </p>
                                    </div>

                                    <div class="modal-refus__actions">

                                        <button type="button" class="modal-refus__annuler" id="annuler-modal-refus">
                                            Annuler
                                        </button>

                                        <button type="submit" class="vr-btn vr-btn--danger">
                                            <span class="material-symbols-outlined">cancel</span>
                                            Confirmer le refus
                                        </button>

                                    </div>

                                </form>

                            </div>
                        </div>

                        <form action="{{ route('dossier.autoriserModification', $dossier->NumDossier) }}"
                            method="POST">
                            @csrf

                            <button type="button" class="vr-btn vr-btn--ghost" id="btn-request-info">

                                <span class="material-symbols-outlined">
                                    announcement
                                </span>

                                Mise en attente du demande
                            </button>
                        </form>

                        <form action="{{ route('dossier.valider-devis', $dossier->NumDossier) }}" method="POST"
                            onsubmit="return confirm('Confirmer la validation du dossier et la génération du devis ?');">
                            @csrf

                            <button type="submit" class="vr-btn vr-btn--primary" id="btn-validate-dossier">
                                <span class="material-symbols-outlined">send_time_extension</span>
                                Valider le dossier et générer le devis estimatif
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Toast de confirmation -->
            <div id="action-toast">
                <div class="vr-toast__icon">
                    <span class="material-symbols-outlined">check</span>
                </div>
                <div class="vr-toast__txt">
                    <span class="vr-toast__title">Dossier #RAC-2025-0842 Validé</span>
                    <span class="vr-toast__msg">Devis de 1 970,40 € transmis à M. Dupont
                        (m.dupont@ouest-mail.fr).</span>
                </div>
            </div>
        </div>
    </main>

    <footer class="vr-footer">
        <span>Plateforme JIRAMA • Direction Technique de Distribution • NF C 14-100</span>
        <span class="vr-footer__version">v4.8.2-PROD</span>
    </footer>
</div>
{{-- FENÊTRE DE DEMANDE DE RÉGULARISATION --}}
<div class="regularisation-modal" id="modal-regularisation">

    <div class="regularisation-overlay" id="fermer-modal"></div>

    <div class="regularisation-contenu">

        {{-- EN-TÊTE --}}
        <div class="regularisation-header">

            <div>
                <span class="regularisation-surtitre">
                    INSTRUCTION DU DOSSIER
                </span>

                <h2>Demander des documents rectificatifs</h2>

                <p>
                    Sélectionnez les documents que le demandeur
                    doit compléter ou remplacer.
                </p>
            </div>

            <button type="button" class="regularisation-fermer" id="btn-fermer-modal">
                &times;
            </button>

        </div>

        {{-- FORMULAIRE --}}
        <form action="{{ route('dossier.autoriserModification', $dossier->NumDossier) }}" method="POST"
            id="form-regularisation">

            @csrf

            <div class="regularisation-info">
                <span class="material-symbols-outlined">
                    info
                </span>

                Les documents sélectionnés seront les seuls
                que le client pourra déposer ou remplacer.
            </div>

            <div class="regularisation-liste">

                {{-- PHOTO IDENTITÉ --}}
                <label class="regularisation-item">
                    <input type="checkbox" name="documents_a_modifier[]" value="photo_identite">

                    <span class="material-symbols-outlined">
                        account_box
                    </span>

                    <span class="regularisation-description">
                        <strong>Photo d'identité</strong>
                        <small>Demander une nouvelle photo d'identité.</small>
                    </span>
                </label>

                {{-- JUSTIFICATIF DOMICILE --}}
                <label class="regularisation-item">
                    <input type="checkbox" name="documents_a_modifier[]" value="justificatif_domicile">

                    <span class="material-symbols-outlined">
                        home
                    </span>

                    <span class="regularisation-description">
                        <strong>Justificatif de domicile</strong>
                        <small>Remplacement du justificatif de domicile.</small>
                    </span>
                </label>

                {{-- CIN --}}
                <label class="regularisation-item">
                    <input type="checkbox" name="documents_a_modifier[]" value="piece_identite">

                    <span class="material-symbols-outlined">
                        badge
                    </span>

                    <span class="regularisation-description">
                        <strong>Copie de la CIN</strong>
                        <small>Rectification de la pièce d'identité.</small>
                    </span>
                </label>

                {{-- DEMANDE SIGNÉE --}}
                <label class="regularisation-item">
                    <input type="checkbox" name="documents_a_modifier[]" value="demande_signee">

                    <span class="material-symbols-outlined">
                        description
                    </span>

                    <span class="regularisation-description">
                        <strong>Demande de branchement signée</strong>
                        <small>Remplacement de la demande signée.</small>
                    </span>
                </label>

                {{-- AUTORISATION PASSAGE --}}
                <label class="regularisation-item">
                    <input type="checkbox" name="documents_a_modifier[]" value="autorisation_passage">

                    <span class="material-symbols-outlined">
                        handshake
                    </span>

                    <span class="regularisation-description">
                        <strong>Autorisation de passage</strong>
                        <small>Convention ou autorisation de passage signée.</small>
                    </span>
                </label>

                {{-- PHOTOS TERRAIN --}}
                <label class="regularisation-item">
                    <input type="checkbox" name="documents_a_modifier[]" value="photos_terrain">

                    <span class="material-symbols-outlined">
                        photo_camera
                    </span>

                    <span class="regularisation-description">
                        <strong>Photos du terrain</strong>
                        <small>Ajout ou complément des photos du terrain.</small>
                    </span>
                </label>

            </div>

            <div class="regularisation-erreur" id="erreur-selection">
                Veuillez sélectionner au moins un document.
            </div>

            {{-- ACTIONS --}}
            <div class="regularisation-actions">

                <button type="button" class="regularisation-annuler" id="btn-annuler-modal">
                    Annuler
                </button>

                <button type="submit" class="regularisation-confirmer">

                    <span class="material-symbols-outlined">
                        send
                    </span>

                    Confirmer la demande
                </button>

            </div>

        </form>

    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const modal = document.getElementById('modal-regularisation');

        const ouvrir = document.getElementById('btn-request-info');
        const fermer = document.getElementById('btn-fermer-modal');
        const annuler = document.getElementById('btn-annuler-modal');
        const overlay = document.getElementById('fermer-modal');

        const formulaire = document.getElementById('form-regularisation');
        const erreur = document.getElementById('erreur-selection');

        function ouvrirModal() {
            modal.classList.add('active');
        }

        function fermerModal() {
            modal.classList.remove('active');
        }

        ouvrir?.addEventListener('click', ouvrirModal);

        fermer?.addEventListener('click', fermerModal);
        annuler?.addEventListener('click', fermerModal);
        overlay?.addEventListener('click', fermerModal);

        formulaire?.addEventListener('submit', function(event) {

            const selections = formulaire.querySelectorAll(
                'input[name="documents_a_modifier[]"]:checked'
            );

            if (selections.length === 0) {
                event.preventDefault();
                erreur.classList.add('active');
                return;
            }

            erreur.classList.remove('active');
        });

    });


    document.addEventListener('DOMContentLoaded', function() {

        const boutonOuvrir = document.getElementById('btn-refuse-dossier');
        const modal = document.getElementById('modal-refus-dossier');
        const boutonFermer = document.getElementById('fermer-modal-refus');
        const boutonAnnuler = document.getElementById('annuler-modal-refus');

        if (!boutonOuvrir || !modal) return;

        function ouvrirModal() {
            modal.classList.add('active');
        }

        function fermerModal() {
            modal.classList.remove('active');
        }

        boutonOuvrir.addEventListener('click', ouvrirModal);

        boutonFermer.addEventListener('click', fermerModal);

        boutonAnnuler.addEventListener('click', fermerModal);

        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                fermerModal();
            }
        });

    });
</script>
<script src="{{ asset('js/dossier-instruction.js') }}" defer></script>
