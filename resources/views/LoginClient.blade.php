<title>Portail Client - JIRAMA</title>
<section class="hero-client">
    <div class="hero-client-container">

        <div class="hero-client-content">

            <div class="hero-badge">
                <span class="hero-status-dot"></span>
                Service en ligne · JIRAMA
            </div>

            <h1>
                Votre branchement d'eau,
                <span>en toute simplicité.</span>
            </h1>

            <p class="hero-description">
                Bienvenue sur la Plateforme Nationale de Demande
                de Branchement Neuf en Eau de la JIRAMA.
                Effectuez votre demande en ligne, transmettez vos
                documents et suivez l'évolution de votre dossier
                depuis votre espace client.
            </p>

            <div class="hero-actions">

                <a href="#loginSection" class="hero-btn hero-btn-primary">
                    <i class="fa-solid fa-folder-open"></i>
                    Accéder à mon dossier
                </a>

                <a href="{{ route('demande.create') }}" class="hero-btn hero-btn-secondary">
                    <i class="fa-solid fa-file-circle-plus"></i>
                    Effectuer une demande
                </a>

            </div>

            <div class="hero-features">
                <div class="hero-feature">
                    <span class="hero-feature-icon">
                        <i class="fa-solid fa-laptop"></i>
                    </span>
                    <div>
                        <strong>100 % en ligne</strong>
                        <small>Une démarche simplifiée</small>
                    </div>
                </div>

                <div class="hero-feature">
                    <span class="hero-feature-icon">
                        <i class="fa-solid fa-file-circle-check"></i>
                    </span>
                    <div>
                        <strong>Suivi de dossier</strong>
                        <small>Consultez son évolution</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="hero-client-visual">
            <div class="hero-visual-circle"></div>

            <div class="hero-visual-card">
                <div class="hero-water-icon">
                    <i class="fa-solid fa-droplet"></i>
                </div>

                <span class="hero-visual-label">
                    VOTRE SERVICE PUBLIC
                </span>

                <h2>Un accès simplifié à l'eau</h2>

                <p>
                    Réalisez vos démarches à distance
                    et suivez votre demande étape par étape.
                </p>

                <div class="hero-visual-line"></div>

                <div class="hero-visual-footer">
                    <i class="fa-solid fa-shield-halved"></i>
                    Une plateforme dédiée aux demandeurs
                </div>
            </div>

            <div class="hero-floating-icon hero-floating-top">
                <i class="fa-solid fa-droplet"></i>
            </div>

            <div class="hero-floating-icon hero-floating-bottom">
                <i class="fa-solid fa-file-circle-check"></i>
            </div>
        </div>

    </div>
</section>

<section id="loginSection">
    <div class="login">

        <!-- Partie description -->
        <div class="descr">
            <span class="descr-bulle descr-bulle--1" aria-hidden="true"></span>
            <span class="descr-bulle descr-bulle--2" aria-hidden="true"></span>

            <div class="logo-cadre">
                <img class="logo" src="{{ asset('photos/Water.png') }}" alt="Logo">
            </div>

            <div class="titre">
                <span>Portail declaratif &amp; Consultation</span>
            </div>

            <p class="description">
                Déposez votre demande de raccordement,
                suivez votre dossier en temps réel ou réalisez
                votre relevé de mesure géoréférencé sur site.
            </p>

            <svg class="descr-vague" viewBox="0 0 400 60" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 30 C 60 0, 120 60, 200 30 S 340 0, 400 30 L400 60 L0 60 Z" />
            </svg>
        </div>

        <!-- Formulaire de connexion -->
        <form class="formulaire" method="POST" action="{{ route('client.login.submit') }}" novalidate>
            @csrf

            <label for="reference">
                Référence dossier ou Courriel demandeur
            </label>
            <div class="champ">
                <svg class="champ-icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 4h16v16H4z" opacity="0" />
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
                <input type="text" id="reference" name="reference" value="{{ old('reference') }}"
                    placeholder="Ex: RAC-2025-8842 ou client@domaine.com" autocomplete="username" autofocus required
                    @error('reference') class="is-invalid" aria-invalid="true" @enderror>
            </div>

            @error('reference')
                <p class="msgError">{{ $message }}</p>
            @enderror

            <div class="password-label">
                <label for="password">Code d'accès sécurisé</label>
                <a href="{{ route('client.password.request') }}">
                    Code oublié ?
                </a>
            </div>
            <div class="champ">
                <svg class="champ-icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
                <input type="password" id="password" name="password" placeholder="••••••••"
                    autocomplete="current-password" required
                    @error('password') class="is-invalid" aria-invalid="true" @enderror>
                <button type="button" class="champ-oeil" id="togglePassword" aria-label="Afficher le mot de passe"
                    aria-pressed="false">
                    <svg class="oeil-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg class="oeil-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a18.5 18.5 0 0 1 5.06-5.94M9.9 4.24A9.1 9.1 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                        <path d="M1 1l22 22" />
                    </svg>
                </button>
            </div>

            @error('password')
                <p class="msgError">{{ $message }}</p>
            @enderror

            @if (session('error'))
                <p class="msgError" role="alert">{{ session('error') }}</p>
            @endif

            <button type="submit" class="btn-login">
                <span class="btn-texte">Accéder à mon espace client</span>
                <svg class="btn-fleche" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
                <span class="btn-spinner" aria-hidden="true"></span>
            </button>
        </form>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('#loginSection .formulaire');
        var pwd = document.getElementById('password');
        var oeil = document.getElementById('togglePassword');

        oeil.addEventListener('click', function() {
            var afficher = pwd.type === 'password';
            pwd.type = afficher ? 'text' : 'password';
            oeil.classList.toggle('is-shown', afficher);
            oeil.setAttribute('aria-pressed', afficher ? 'true' : 'false');
            oeil.setAttribute('aria-label', afficher ? 'Masquer le mot de passe' :
                'Afficher le mot de passe');
        });

        // Retire le rouge dès que l'utilisateur corrige le champ
        form.querySelectorAll('input.is-invalid').forEach(function(input) {
            input.addEventListener('input', function() {
                input.classList.remove('is-invalid');
            });
        });

        // État "chargement" pour éviter les doubles clics
        form.addEventListener('submit', function() {
            if (!form.checkValidity()) return;
            form.querySelector('.btn-login').classList.add('is-loading');
            form.querySelector('.btn-login').disabled = true;
        });
        window.addEventListener('pageshow', function() {
            var b = form.querySelector('.btn-login');
            b.classList.remove('is-loading');
            b.disabled = false;
        });
    });
</script>
<style>
    /*login*/
    #loginSection {
        --bleu: #0b5394;
        --bleu-fonce: #073763;
        --orange: #f58220;
        --orange-fonce: #d96d0f;
        --texte: #0f172a;
        --gris: #64748b;
        --bordure: #d5dde8;
        --erreur: #dc2626;

        min-height: 100vh;
        display: grid;
        place-items: center;
        padding: 24px;
        background:
            radial-gradient(circle at 15% 20%, rgba(11, 83, 148, .10), transparent 45%),
            radial-gradient(circle at 85% 80%, rgba(245, 130, 32, .10), transparent 45%),
            #f4f7fb;
        box-sizing: border-box;
    }

    #loginSection *,
    #loginSection *::before,
    #loginSection *::after {
        box-sizing: border-box;
    }

    .login {
        width: 100%;
        max-width: 980px;
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        border-radius: 24px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 25px 60px -15px rgba(7, 55, 99, .35);
    }

    /* ---------- Partie description ---------- */
    .descr {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 22px;
        padding: 56px 44px 90px;
        color: #fff;
        background: linear-gradient(155deg, var(--bleu) 0%, var(--bleu-fonce) 100%);
    }

    .descr-bulle {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
    }

    .descr-bulle--1 {
        width: 280px;
        height: 280px;
        top: -90px;
        right: -90px;
        background: rgba(255, 255, 255, .08);
    }

    .descr-bulle--2 {
        width: 180px;
        height: 180px;
        bottom: 40px;
        left: -60px;
        background: rgba(245, 130, 32, .20);
    }

    .descr-vague {
        position: absolute;
        z-index: -1;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 60px;
        fill: rgba(255, 255, 255, .12);
    }

    .logo-cadre {
        width: 76px;
        height: 76px;
        display: grid;
        place-items: center;
        padding: 12px;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .18);
    }

    .logo {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        display: block;
    }

    .titre span {
        display: block;
        font-size: clamp(1.6rem, 2.6vw, 2.1rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.01em;
    }

    .titre::after {
        content: "";
        display: block;
        width: 56px;
        height: 4px;
        margin-top: 16px;
        border-radius: 999px;
        background: var(--orange);
    }

    .description {
        margin: 0;
        max-width: 38ch;
        font-size: 1rem;
        line-height: 1.7;
        color: rgba(255, 255, 255, .88);
    }

    /* ---------- Formulaire ---------- */
    .formulaire {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 56px 48px;
    }

    .formulaire label {
        display: block;
        margin-bottom: 8px;
        font-size: .88rem;
        font-weight: 700;
        color: var(--texte);
    }

    .champ {
        position: relative;
        margin-bottom: 6px;
    }

    .champ-icone {
        position: absolute;
        top: 50%;
        left: 14px;
        width: 20px;
        height: 20px;
        transform: translateY(-50%);
        color: var(--gris);
        pointer-events: none;
        transition: color .2s;
    }

    .champ input {
        width: 100%;
        height: 52px;
        padding: 0 48px 0 46px;
        font: inherit;
        font-size: .95rem;
        color: var(--texte);
        background: #f8fafc;
        border: 1.5px solid var(--bordure);
        border-radius: 12px;
        outline: none;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .champ input::placeholder {
        color: #94a3b8;
    }

    .champ input:hover {
        border-color: #b4c2d4;
    }

    .champ input:focus {
        background: #fff;
        border-color: var(--bleu);
        box-shadow: 0 0 0 4px rgba(11, 83, 148, .15);
    }

    .champ:focus-within .champ-icone {
        color: var(--bleu);
    }

    .champ input.is-invalid {
        border-color: var(--erreur);
        background: #fef2f2;
    }

    .champ input.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(220, 38, 38, .15);
    }

    .password-label {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-top: 20px;
    }

    .password-label label {
        margin-bottom: 8px;
    }

    .password-label a {
        font-size: .82rem;
        font-weight: 600;
        color: var(--bleu);
        text-decoration: none;
    }

    .password-label a:hover {
        color: var(--orange-fonce);
        text-decoration: underline;
    }

    /* Bouton afficher / masquer */
    .champ-oeil {
        position: absolute;
        top: 50%;
        right: 8px;
        transform: translateY(-50%);
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: var(--gris);
        cursor: pointer;
    }

    .champ-oeil:hover,
    .champ-oeil:focus-visible {
        background: #e8eef6;
        color: var(--texte);
        outline: none;
    }

    .champ-oeil svg {
        width: 20px;
        height: 20px;
    }

    .champ-oeil .oeil-off {
        display: none;
    }

    .champ-oeil.is-shown .oeil-on {
        display: none;
    }

    .champ-oeil.is-shown .oeil-off {
        display: block;
    }

    /* Messages d'erreur */
    .msgError {
        margin: 8px 0 0;
        padding: 9px 12px;
        font-size: .84rem;
        font-weight: 600;
        color: #991b1b;
        background: #fef2f2;
        border-left: 4px solid var(--erreur);
        border-radius: 8px;
    }

    /* Bouton de connexion */
    .btn-login {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        height: 54px;
        margin-top: 28px;
        padding: 0 20px;
        font: inherit;
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, var(--orange) 0%, var(--orange-fonce) 100%);
        border: 0;
        border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 10px 22px -8px rgba(245, 130, 32, .75);
        transition: transform .15s, box-shadow .2s, filter .2s;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px -8px rgba(245, 130, 32, .85);
        filter: brightness(1.04);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .btn-login:focus-visible {
        outline: 3px solid rgba(11, 83, 148, .45);
        outline-offset: 3px;
    }

    .btn-fleche {
        width: 20px;
        height: 20px;
        transition: transform .2s;
    }

    .btn-login:hover .btn-fleche {
        transform: translateX(4px);
    }

    .btn-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, .4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: loginTourne .7s linear infinite;
    }

    .btn-login.is-loading {
        cursor: wait;
        filter: none;
        transform: none;
        opacity: .9;
    }

    .btn-login.is-loading .btn-fleche {
        display: none;
    }

    .btn-login.is-loading .btn-spinner {
        display: inline-block;
    }

    @keyframes loginTourne {
        to {
            transform: rotate(360deg);
        }
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 820px) {
        .login {
            grid-template-columns: 1fr;
            max-width: 520px;
        }

        .descr {
            padding: 36px 28px 64px;
            gap: 16px;
        }

        .logo-cadre {
            width: 60px;
            height: 60px;
            border-radius: 16px;
        }

        .formulaire {
            padding: 36px 28px 40px;
        }
    }

    @media (max-width: 480px) {
        #loginSection {
            padding: 0;
            place-items: stretch;
            background: #fff;
        }

        .login {
            max-width: none;
            border-radius: 0;
            box-shadow: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .btn-login,
        .btn-fleche,
        .champ input {
            transition: none;
        }

        .btn-spinner {
            animation-duration: 1.5s;
        }
    }

    /* ===== SECTION D'ACCUEIL JIRAMA ===== */

    .hero-client {
        position: relative;
        overflow: hidden;
        padding: 90px 7%;
        background: linear-gradient(135deg, #f4f9ff 0%, #ffffff 55%, #eaf5ff 100%);
        font-family: Arial, Helvetica, sans-serif;
    }

    .hero-client::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        top: -220px;
        left: -130px;
        border-radius: 50%;
        background: rgba(16, 112, 210, 0.07);
    }

    .hero-client-container {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        align-items: center;
        gap: 65px;
        max-width: 1250px;
        margin: 0 auto;
    }

    .hero-client-content {
        max-width: 680px;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 16px;
        margin-bottom: 25px;
        border: 1px solid #d6e8fa;
        border-radius: 30px;
        background: #ffffff;
        color: #1457a6;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 5px 20px rgba(20, 87, 166, 0.05);
    }

    .hero-status-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #19a974;
        box-shadow: 0 0 0 4px rgba(25, 169, 116, 0.12);
    }

    .hero-client h1 {
        margin: 0 0 22px;
        color: #102b4e;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.16;
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .hero-client h1 span {
        display: block;
        color: #0875d1;
    }

    .hero-description {
        max-width: 590px;
        margin: 0;
        color: #62748a;
        font-size: 16px;
        line-height: 1.9;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 32px;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 52px;
        padding: 0 22px;
        border: 2px solid transparent;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: transform 0.2s ease, box-shadow 0.2s ease,
            background 0.2s ease;
    }

    .hero-btn:hover {
        transform: translateY(-3px);
    }

    .hero-btn-primary {
        color: #ffffff;
        background: #0875d1;
        box-shadow: 0 9px 22px rgba(8, 117, 209, 0.2);
    }

    .hero-btn-primary:hover {
        color: #ffffff;
        background: #075eaa;
        box-shadow: 0 12px 25px rgba(8, 117, 209, 0.28);
    }

    .hero-btn-secondary {
        color: #0875d1;
        border-color: #b9d9f5;
        background: #ffffff;
    }

    .hero-btn-secondary:hover {
        color: #075eaa;
        border-color: #0875d1;
        background: #f3f9ff;
    }

    .hero-features {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-top: 42px;
    }

    .hero-feature {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .hero-feature-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 12px;
        color: #0875d1;
        background: #e4f2ff;
    }

    .hero-feature strong,
    .hero-feature small {
        display: block;
    }

    .hero-feature strong {
        margin-bottom: 5px;
        color: #193957;
        font-size: 13px;
    }

    .hero-feature small {
        color: #7b8da2;
        font-size: 12px;
    }

    /* ===== CARTE VISUELLE ===== */

    .hero-client-visual {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 400px;
    }

    .hero-visual-circle {
        position: absolute;
        width: min(360px, 90%);
        aspect-ratio: 1;
        border-radius: 50%;
        background: linear-gradient(145deg, #c8e7ff, #eaf6ff);
    }

    .hero-visual-card {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 340px;
        padding: 35px 30px;
        border: 1px solid rgba(255, 255, 255, 0.9);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 25px 70px rgba(27, 81, 133, 0.14);
    }

    .hero-water-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin-bottom: 25px;
        border-radius: 20px;
        color: #ffffff;
        background: linear-gradient(145deg, #168be8, #0759b4);
        font-size: 28px;
    }

    .hero-visual-label {
        color: #0875d1;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .hero-visual-card h2 {
        margin: 13px 0;
        color: #102b4e;
        font-size: 25px;
        line-height: 1.35;
    }

    .hero-visual-card p {
        margin: 0;
        color: #708198;
        font-size: 13px;
        line-height: 1.8;
    }

    .hero-visual-line {
        height: 1px;
        margin: 23px 0 18px;
        background: #e7eef5;
    }

    .hero-visual-footer {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #526981;
        font-size: 11px;
        font-weight: 600;
    }

    .hero-visual-footer i {
        color: #15976c;
    }

    .hero-floating-icon {
        position: absolute;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        border: 4px solid #ffffff;
        border-radius: 17px;
        background: #ffffff;
        color: #0875d1;
        box-shadow: 0 10px 30px rgba(27, 81, 133, 0.12);
        font-size: 20px;
    }

    .hero-floating-top {
        top: 30px;
        right: 5px;
    }

    .hero-floating-bottom {
        bottom: 30px;
        left: 0;
        color: #15976c;
    }

    /* ===== RESPONSIVE ===== */

    @media (max-width: 900px) {
        .hero-client {
            padding: 65px 6%;
        }

        .hero-client-container {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .hero-client-content {
            max-width: 100%;
        }

        .hero-client-visual {
            min-height: 370px;
        }
    }

    @media (max-width: 520px) {
        .hero-client {
            padding: 45px 20px;
        }

        .hero-client h1 {
            font-size: 35px;
            letter-spacing: -0.8px;
        }

        .hero-description {
            font-size: 14px;
            line-height: 1.8;
        }

        .hero-actions {
            flex-direction: column;
        }

        .hero-btn {
            width: 100%;
            box-sizing: border-box;
        }

        .hero-features {
            flex-direction: column;
            gap: 18px;
            margin-top: 30px;
        }

        .hero-client-visual {
            min-height: 340px;
        }

        .hero-visual-card {
            max-width: 300px;
            padding: 28px 23px;
        }

        .hero-floating-top {
            right: -3px;
        }

        .hero-floating-bottom {
            left: -3px;
        }
    }
</style>
