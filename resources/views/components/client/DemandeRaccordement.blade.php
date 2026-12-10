{{-- resources/views/components/demande-raccordement.blade.php --}}
@props([
    'action' => route('demande.store'),
    'nom' => old('nom', 'RAKOTO'),
    'prenom' => old('prenom', 'Jean Michel'),
    'cin' => old('cin', '101245789630'),
    'telephone' => old('telephone', '+261 34 12 345 67'),
    'email' => old('email', 'jean.rakoto@example.com'),
])
@php
    // Numéro national (9 chiffres, sans 0 ni +261) pour le champ téléphone
    $telDigits = preg_replace('/\D/', '', $telephone);
    if (str_starts_with($telDigits, '261')) {
        $telDigits = substr($telDigits, 3);
    }
    $telDigits = substr(ltrim($telDigits, '0'), 0, 9);
    $telLocal = trim(preg_replace('/^(\d{2})(\d{2})(\d{3})(\d{2})$/', '$1 $2 $3 $4', $telDigits));
    $telComplet = strlen($telDigits) === 9 ? '+261 ' . $telLocal : '';
@endphp
<link rel="stylesheet" href="{{ asset('css/DemandeRaccordement.css') }}">
<div class="vr-page">


    <section class="vr-hero">
        <div class="vr-hero-inner">
            <div class="vr-hero-heading">
                <div>
                    <span class="vr-eyebrow"><span class="vr-live-dot"></span> Dossier d'accès au réseau d'eau potable ·
                        Branchement particulier</span>
                    <h1>Nouvelle demande de branchement d’eau potable</h1>
                    <p>Renseignez les informations du demandeur et joignez les pièces justificatives nécessaires à
                        l’étude de votre demande de branchement d’eau.</p>
                </div>
                <div class="vr-compliance">
                    <span class="vr-compliance-icon">✓</span>
                    <span><strong>Conformité réglementaire</strong><small>Les pièces transmises seront examinées par le
                            service de distribution d’eau.</small></span>
                </div>
            </div>

            <div class="vr-steps" aria-label="Étapes du formulaire">
                <div class="vr-step vr-step-active">
                    <span class="vr-step-number">1</span>
                    <span><small>Étape active</small><strong>Identité et pièces</strong></span>
                    <span class="vr-step-symbol">✎</span>
                </div>
                <div class="vr-step">
                    <span class="vr-step-number">2</span>
                    <span><small>Étape suivante</small><strong>Localisation du branchement</strong></span>
                </div>
                <div class="vr-step">
                    <span class="vr-step-number">3</span>
                    <span><small>Dernière étape</small><strong>Récapitulatif et soumission</strong></span>
                </div>
            </div>
        </div>
    </section>


    <div class="vr-workspace">
        <form class="vr-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">
            @csrf

            <section class="vr-card">
                <div class="vr-section-heading">
                    <span class="vr-section-icon">01</span>
                    <div>
                        <h2>Identité civile et coordonnées</h2>
                        <p>Tous les champs marqués d’un astérisque (*) sont obligatoires.</p>
                    </div>
                </div>

                <fieldset class="vr-fieldset">
                    <legend>Statut juridique du demandeur <em>*</em></legend>
                    <div class="vr-choice-grid">
                        <label class="vr-choice">
                            <input type="radio" name="statut_demandeur" value="proprietaire"
                                {{ old('statut_demandeur', 'proprietaire') === 'proprietaire' ? 'checked' : '' }}
                                required>
                            <span><strong>Propriétaire occupant / titulaire foncier</strong><small>Titulaire du droit
                                    d’occupation et futur abonné au service d’eau.</small></span>
                        </label>
                        <label class="vr-choice">
                            <input type="radio" name="statut_demandeur" value="mandataire"
                                {{ old('statut_demandeur') === 'mandataire' ? 'checked' : '' }}>
                            <span><strong>Mandataire / locataire avec accord</strong><small>Agit avec une procuration ou
                                    un accord écrit du propriétaire.</small></span>
                        </label>
                    </div>
                    @error('statut_demandeur')
                        <p class="vr-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="vr-fields-two">
                    <div class="vr-field">
                        <label for="nom">Nom de famille <em>*</em></label>
                        <input id="nom" name="nom" type="text" value="{{ $nom }}"
                            placeholder="Ex. : RAKOTONDRAZAFY" autocomplete="family-name" required>
                        <small>Identique à la pièce officielle d’identité.</small>
                        @error('nom')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="vr-field">
                        <label for="prenom">Prénom(s) <em>*</em></label>
                        <input id="prenom" name="prenom" type="text" value="{{ $prenom }}"
                            placeholder="Ex. : Jean-Marc" autocomplete="given-name" required>
                        <small>Tel qu’indiqué sur votre pièce d’identité.</small>
                        @error('prenom')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="vr-cin-panel">
                    <div class="vr-cin-title">
                        <label for="cin">Numéro de Carte d’Identité Nationale (CIN) <em>*</em></label>
                        <span>12 chiffres requis</span>
                    </div>
                    <input id="cin" name="cin" type="text" inputmode="numeric" maxlength="12"
                        pattern="[0-9]{12}" value="{{ preg_replace('/\D/', '', $cin) }}" placeholder="101245789630"
                        aria-describedby="cin-help cin-counter" required>
                    <div class="vr-cin-foot">
                        <small id="cin-help">Saisissez les 12 chiffres sans espace.</small>
                        <small id="cin-counter">0 / 12 chiffres</small>
                    </div>
                    @error('cin')
                        <p class="vr-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="vr-fields-two">
                    <div class="vr-field">
                        <label for="telephone_local">Téléphone mobile <em>*</em></label>
                        <div class="vr-phone">
                            <span class="vr-phone-prefix" aria-hidden="true">
                                {{-- Drapeau de Madagascar (SVG : s'affiche aussi sous Windows) --}}
                                <svg viewBox="0 0 3 2" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                    <rect width="3" height="2" fill="#fff" />
                                    <rect x="1" width="2" height="1" fill="#fc3d32" />
                                    <rect x="1" y="1" width="2" height="1" fill="#007e3a" />
                                </svg>
                                <span>+261</span>
                            </span>
                            <input id="telephone_local" type="tel" inputmode="numeric" maxlength="12"
                                value="{{ $telLocal }}" placeholder="34 12 345 67" autocomplete="tel-national"
                                aria-describedby="tel-help" required>
                        </div>
                        {{-- Valeur réellement envoyée : +261 XX XX XXX XX --}}
                        <input id="telephone" name="telephone" type="hidden" value="{{ $telComplet }}">
                        <small id="tel-help">Numéro malgache à 9 chiffres (ex. 34 12 345 67). Il sert à vous contacter
                            avant le passage du technicien.</small>
                        @error('telephone')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="vr-field">
                        <label for="email">Adresse e-mail <em>*</em></label>
                        <input id="email" name="email" type="email" value="{{ $email }}"
                            placeholder="nom@domaine.com" autocomplete="email" required>
                        <small>Pour recevoir le devis et les avis relatifs au dossier.</small>
                        @error('email')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="vr-fields-two">
                    <div class="vr-field">
                        <label for="password">Mot de passe <em>*</em></label>
                        <div class="vr-pass">
                            <input id="password" name="password" type="password" minlength="8"
                                autocomplete="new-password" placeholder="8 caractères minimum" required>
                            <button class="vr-eye" type="button" data-target="password"
                                aria-label="Afficher le mot de passe" aria-pressed="false">
                                <svg class="vr-eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="vr-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path
                                        d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a18.5 18.5 0 0 1 5.06-5.94M9.9 4.24A9.1 9.1 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                    <path d="M1 1l22 22" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="vr-field">
                        <label for="password_confirmation">Confirmer le mot de passe <em>*</em></label>
                        <div class="vr-pass">
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                minlength="8" autocomplete="new-password" placeholder="Répétez votre mot de passe"
                                required>
                            <button class="vr-eye" type="button" data-target="password_confirmation"
                                aria-label="Afficher le mot de passe" aria-pressed="false">
                                <svg class="vr-eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="vr-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path
                                        d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a18.5 18.5 0 0 1 5.06-5.94M9.9 4.24A9.1 9.1 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                    <path d="M1 1l22 22" />
                                </svg>
                            </button>
                        </div>
                        <p class="vr-error" data-pass-match hidden>Les mots de passe ne correspondent pas.</p>
                    </div>
                </div>
            </section>

            <section class="vr-card">
                <div class="vr-section-heading vr-section-heading-between">
                    <div class="vr-heading-main">
                        <span class="vr-section-icon vr-section-icon-blue">02</span>
                        <div>
                            <h2>Pièces justificatives obligatoires</h2>
                            <p>Formats admis selon les règles de validation du serveur. Vérifiez que chaque document est
                                lisible.</p>
                        </div>
                    </div>
                    <span class="vr-count-badge">Documents à joindre</span>
                </div>

                <div class="vr-doc-grid">
                    <div class="vr-doc-card">
                        <div class="vr-doc-heading">
                            <span class="vr-doc-icon">ID</span>
                            <div>
                                <h3>Photo d’identité</h3>
                                <p>Portrait récent, fond neutre et visage dégagé.</p>
                            </div>
                        </div>
                        <div class="vr-mock-file">
                            <span class="vr-mock-file-icon">JPG</span>
                            <span><strong>photo_identite_demo.jpg</strong><small>1,2 Mo · Aperçu fictif</small></span>
                            <span class="vr-mock-status">Exemple</span>
                        </div>
                        <label class="vr-upload" for="photo_identite">
                            <span class="vr-upload-symbol">＋</span><strong>Remplacer la photo</strong><small>JPG, JPEG
                                ou PNG</small>
                            <input id="photo_identite" name="photo_identite" type="file"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                        </label>
                        @error('photo_identite')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="vr-doc-card">
                        <div class="vr-doc-heading">
                            <span class="vr-doc-icon">PDF</span>
                            <div>
                                <h3>Justificatif de domicile</h3>
                                <p>Certificat de résidence, titre foncier ou document admis.</p>
                            </div>
                        </div>
                        <div class="vr-mock-file">
                            <span class="vr-mock-file-icon vr-mock-pdf">PDF</span>
                            <span><strong>certificat_residence_demo.pdf</strong><small>850 Ko · Aperçu
                                    fictif</small></span>
                            <span class="vr-mock-status">Exemple</span>
                        </div>
                        <label class="vr-upload" for="justificatif_domicile">
                            <span class="vr-upload-symbol">＋</span><strong>Remplacer le document</strong><small>PDF ou
                                image</small>
                            <input id="justificatif_domicile" name="justificatif_domicile" type="file"
                                accept=".pdf,.jpg,.jpeg,.png,.webp">
                        </label>
                        @error('justificatif_domicile')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="vr-doc-card">
                        <div class="vr-doc-heading">
                            <span class="vr-doc-icon vr-doc-icon-gold">CIN</span>
                            <div>
                                <h3>Copie de la CIN (recto/verso) <em>*</em></h3>
                                <p>Carte lisible, angles visibles et sans reflet.</p>
                            </div>
                        </div>
                        <label class="vr-upload" for="cin_document">
                            <span class="vr-upload-symbol">＋</span><strong>Importer la copie de la
                                CIN</strong><small>PDF, JPG ou PNG</small>
                            <input id="cin_document" name="cin_document" type="file"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </label>
                        @error('cin_document')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="vr-doc-card">
                        <div class="vr-doc-heading">
                            <span class="vr-doc-icon vr-doc-icon-gold">✎</span>
                            <div>
                                <h3>Demande manuscrite signée <em>*</em></h3>
                                <p>Lettre datée et signée sollicitant le branchement d’eau.</p>
                            </div>
                        </div>
                        <label class="vr-upload" for="demande_signee">
                            <span class="vr-upload-symbol">＋</span><strong>Importer la demande
                                signée</strong><small>PDF ou photo lisible</small>
                            <input id="demande_signee" name="demande_signee" type="file"
                                accept=".pdf,.jpg,.jpeg,.png" required>
                        </label>
                        @error('demande_signee')
                            <p class="vr-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="vr-legal-card">
                <div class="vr-legal-icon">⚙</div>
                <div class="vr-legal-content">
                    <h2>Intervention du technicien sur site</h2>
                    <p>Après validation du dossier, un technicien pourra intervenir à l’adresse indiquée dans l’étape
                        suivante pour mesurer la distance entre la source d’eau et votre maison, examiner les conditions
                        techniques du branchement et préparer le devis.</p>
                </div>
                <label class="vr-certification">
                    <input id="certification" name="certification" type="checkbox" value="1" required
                        {{ old('certification') ? 'checked' : '' }}>
                    <span><strong>Déclaration sur l’honneur <em>*</em></strong><small>Je certifie l’exactitude des
                            informations et l’authenticité des documents fournis. J’autorise l’accès à la propriété pour
                            les opérations techniques nécessaires au branchement d’eau.</small></span>
                </label>
                @error('certification')
                    <p class="vr-error vr-error-light">{{ $message }}</p>
                @enderror
            </section>

            <div class="vr-actions">
                <button class="vr-btn vr-btn-secondary" type="reset">Réinitialiser le formulaire</button>
                <button class="vr-btn vr-btn-primary" type="submit">Valider et continuer <span
                        aria-hidden="true">→</span></button>
            </div>
        </form>

        <aside class="vr-sidebar">
            <section class="vr-card vr-checklist" data-checklist>
                <h2><span class="vr-aside-icon">✓</span> Contrôle de recevabilité</h2>
                <p>Cette liste se met à jour automatiquement selon les informations saisies et les fichiers joints.</p>

                <div class="vr-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"
                    data-progress>
                    <div class="vr-progress-bar" data-progress-bar></div>
                </div>
                <p class="vr-checklist-count" data-check-count>0 / 10 éléments complétés</p>

                <ul>
                    <li data-check="identite"><span>•</span> Nom et prénom(s) renseignés</li>
                    <li data-check="cin"><span>•</span> CIN comportant 12 chiffres</li>
                    <li data-check="telephone"><span>•</span> Téléphone malgache valide (+261)</li>
                    <li data-check="email"><span>•</span> Adresse e-mail valide</li>
                    <li data-check="password"><span>•</span> Mot de passe valide et confirmé</li>
                    <li data-check="cin_document"><span>•</span> Copie de la CIN jointe</li>
                    <li data-check="photo_identite"><span>•</span> Photo d’identité nette</li>
                    <li data-check="justificatif_domicile"><span>•</span> Justificatif de domicile</li>
                    <li data-check="demande_signee"><span>•</span> Demande manuscrite signée</li>
                    <li data-check="certification"><span>•</span> Déclaration sur l’honneur cochée</li>
                </ul>

                <p class="vr-checklist-summary" data-check-summary role="status" aria-live="polite"></p>
            </section>

            <section class="vr-help-card">
                <h2><span class="vr-aside-icon">↔</span> Préparer la visite technique</h2>
                <p>Assurez-vous que le technicien pourra accéder à la limite de votre propriété, à la source d’eau la
                    plus proche et à l’emplacement prévu pour le compteur d’eau.</p>
                <div class="vr-help-meta"><span>Suivi de la demande</span><strong>Depuis votre espace client</strong>
                </div>
            </section>

            <section class="vr-support">
                <span class="vr-support-icon">?</span>
                <div><small>Besoin d’aide ?</small><strong>Contactez le service client</strong>
                    <p>Utilisez les coordonnées officielles de votre agence.</p>
                </div>
            </section>
        </aside>
    </div>

    <footer class="vr-footer">
        <strong>JIRO SY RANO MALAGASY</strong>
        <span>Portail de demande de branchement d’eau potable</span>
        <span>© {{ date('Y') }} · Tous droits réservés</span>
    </footer>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('.vr-form');
        if (!form) return;
        var $ = function(id) {
            return document.getElementById(id);
        };

        /* ---------- CIN : 12 chiffres ---------- */
        var cin = $('cin');
        var counter = $('cin-counter');
        if (cin && counter) {
            var updateCounter = function() {
                cin.value = cin.value.replace(/\D/g, '').slice(0, 12);
                counter.textContent = cin.value.length + ' / 12 chiffres';
                counter.classList.toggle('is-complete', cin.value.length === 12);
            };
            cin.addEventListener('input', updateCounter);
            updateCounter();
        }

        /* ---------- Téléphone : +261 fixe, 9 chiffres à saisir ---------- */
        var telLocal = $('telephone_local');
        var telFull = $('telephone');
        var telValide = false;

        function majTel() {
            var d = telLocal.value.replace(/\D/g, '');
            if (d.indexOf('261') === 0) d = d.slice(3); // numéro collé avec l'indicatif
            d = d.replace(/^0+/, '').slice(0, 9); // on retire le 0 initial (034… → 34…)
            telLocal.value = [d.slice(0, 2), d.slice(2, 4), d.slice(4, 7), d.slice(7, 9)]
                .filter(Boolean).join(' ');
            telValide = /^3\d{8}$/.test(d); // mobiles malgaches : 32, 33, 34, 37, 38, 39
            telFull.value = telValide ? '+261 ' + telLocal.value : '';
            telLocal.setCustomValidity(d && !telValide ?
                'Entrez un numéro malgache valide : 9 chiffres commençant par 3 (ex. 34 12 345 67).' :
                '');
        }
        telLocal.addEventListener('input', majTel);
        majTel();

        /* ---------- Mots de passe : afficher / masquer + confirmation ---------- */
        document.querySelectorAll('.vr-eye').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var input = $(btn.dataset.target);
                var afficher = input.type === 'password';
                input.type = afficher ? 'text' : 'password';
                btn.classList.toggle('is-shown', afficher);
                btn.setAttribute('aria-pressed', afficher ? 'true' : 'false');
                btn.setAttribute('aria-label', afficher ? 'Masquer le mot de passe' :
                    'Afficher le mot de passe');
            });
        });

        var pwd = $('password'),
            conf = $('password_confirmation');
        var matchMsg = document.querySelector('[data-pass-match]');

        function majMdp() {
            var diff = conf.value !== '' && conf.value !== pwd.value;
            conf.setCustomValidity(diff ? 'Les mots de passe ne correspondent pas.' : '');
            matchMsg.hidden = !diff;
        }
        pwd.addEventListener('input', majMdp);
        conf.addEventListener('input', majMdp);

        /* ---------- Fichiers : nom du fichier choisi ---------- */
        document.querySelectorAll('.vr-upload input[type="file"]').forEach(function(input) {
            input.addEventListener('change', function() {
                var label = input.closest('.vr-upload');
                var strong = label.querySelector('strong');
                if (input.files && input.files.length) {
                    strong.textContent = input.files[0].name;
                    label.classList.add('has-file');
                } else {
                    label.classList.remove('has-file');
                }
            });
        });

        /* ---------- Contrôle de recevabilité dynamique ---------- */
        var liste = document.querySelector('[data-checklist]');
        var items = liste.querySelectorAll('[data-check]');
        var barre = liste.querySelector('[data-progress-bar]');
        var barreAria = liste.querySelector('[data-progress]');
        var compteur = liste.querySelector('[data-check-count]');
        var resume = liste.querySelector('[data-check-summary]');
        var email = $('email');

        function aFichier(id) {
            var f = $(id);
            return !!(f && f.files && f.files.length);
        }

        function regles() {
            return {
                identite: $('nom').value.trim().length >= 2 && $('prenom').value.trim().length >= 2,
                cin: cin.value.length === 12,
                telephone: telValide,
                email: email.value.trim() !== '' && email.validity.valid,
                password: pwd.value.length >= 8 && pwd.value === conf.value,
                cin_document: aFichier('cin_document'),
                photo_identite: aFichier('photo_identite'),
                justificatif_domicile: aFichier('justificatif_domicile'),
                demande_signee: aFichier('demande_signee'),
                certification: $('certification').checked
            };
        }

        function majControle() {
            var r = regles();
            var ok = 0;
            items.forEach(function(li) {
                var valide = !!r[li.dataset.check];
                li.classList.toggle('is-ok', valide);
                li.querySelector('span').textContent = valide ? '✓' : '•';
                if (valide) ok++;
            });
            var total = items.length;
            var pct = Math.round((ok / total) * 100);
            barre.style.width = pct + '%';
            barreAria.setAttribute('aria-valuenow', pct);
            compteur.textContent = ok + ' / ' + total + ' éléments complétés';
            liste.classList.toggle('is-complete', ok === total);
            resume.textContent = ok === total ?
                'Dossier complet : vous pouvez valider et continuer.' :
                'Il reste ' + (total - ok) + ' élément' + (total - ok > 1 ? 's' : '') +
                ' à compléter avant de continuer.';
        }

        form.addEventListener('input', majControle);
        form.addEventListener('change', majControle);
        form.addEventListener('reset', function() {
            // Laisse le navigateur remettre les champs à zéro avant de recalculer
            setTimeout(function() {
                majTel();
                majMdp();
                updateCounter && updateCounter();
                majControle();
            }, 0);
        });
        majControle();
    });
</script>
