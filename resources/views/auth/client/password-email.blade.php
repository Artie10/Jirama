<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code oublié - VoltaRéseau</title>

    <style>
        :root {
            --bleu: #0b4f9c;
            --bleu-fonce: #083b75;
            --accent: #f5a623;
            --texte: #1f2937;
            --texte-doux: #6b7280;
            --bordure: #d1d9e6;
            --fond: #eef3fa;
            --carte: #ffffff;
            --erreur: #b42318;
            --erreur-fond: #fef3f2;
            --succes: #067647;
            --succes-fond: #ecfdf3;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bleu: #4c8fe0;
                --bleu-fonce: #3a78c4;
                --texte: #e5e7eb;
                --texte-doux: #9ca3af;
                --bordure: #374151;
                --fond: #0f172a;
                --carte: #1e293b;
                --erreur: #fca5a5;
                --erreur-fond: #3b1d1d;
                --succes: #86efac;
                --succes-fond: #14301f;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
            color: var(--texte);
            background:
                radial-gradient(circle at 15% 10%, rgba(11, 79, 156, 0.14), transparent 45%),
                radial-gradient(circle at 85% 90%, rgba(245, 166, 35, 0.16), transparent 45%),
                var(--fond);
        }

        .carte {
            width: 100%;
            max-width: 440px;
            background: var(--carte);
            border-radius: 16px;
            padding: 36px 32px 28px;
            border-top: 5px solid var(--bleu);
            box-shadow: 0 12px 32px rgba(11, 79, 156, 0.14);
        }

        .carte::before {
            content: "";
            display: block;
            width: 56px;
            height: 56px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='2' y='5' width='20' height='14' rx='2'/%3E%3Cpath d='m2 7 10 6 10-6'/%3E%3C/svg%3E") center / 28px no-repeat,
                linear-gradient(135deg, var(--bleu), var(--bleu-fonce));
        }

        h2 {
            margin: 0 0 8px;
            text-align: center;
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--bleu);
        }

        .intro {
            margin: 0 0 24px;
            text-align: center;
            font-size: 0.95rem;
            line-height: 1.5;
            color: var(--texte-doux);
        }

        .alerte {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .alerte-succes {
            border-left: 4px solid var(--succes);
            background: var(--succes-fond);
            color: var(--succes);
        }

        .alerte-erreur {
            border-left: 4px solid var(--erreur);
            background: var(--erreur-fond);
            color: var(--erreur);
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--texte);
        }

        input[type="email"] {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 1rem;
            color: var(--texte);
            background: var(--carte);
            border: 1.5px solid var(--bordure);
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="email"]:focus {
            border-color: var(--bleu);
            box-shadow: 0 0 0 4px rgba(11, 79, 156, 0.16);
        }

        .erreur {
            margin: -10px 0 16px;
            font-size: 0.85rem;
            color: var(--erreur);
        }

        button {
            margin-top: 6px;
            padding: 13px 16px;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, var(--bleu), var(--bleu-fonce));
            border: none;
            border-radius: 10px;
            box-shadow: 0 6px 14px rgba(11, 79, 156, 0.25);
            transition: transform 0.15s, box-shadow 0.15s, filter 0.15s;
        }

        button:hover {
            transform: translateY(-1px);
            filter: brightness(1.08);
            box-shadow: 0 8px 18px rgba(11, 79, 156, 0.32);
        }

        button:active {
            transform: translateY(0);
        }

        button:focus-visible,
        .lien-retour:focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 2px;
        }

        .lien-retour {
            display: block;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--bordure);
            text-align: center;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--bleu);
            text-decoration: none;
        }

        .lien-retour:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .carte {
                padding: 28px 20px 22px;
            }
        }
    </style>
</head>

<body>

    <div class="carte">

        <h2>Réinitialisation du code d'accès</h2>

        <p class="intro">
            Saisissez l'adresse email associée à votre dossier.
            Vous recevrez un lien pour réinitialiser votre code d'accès.
        </p>

        @if (session('success'))
            <div class="alerte alerte-succes">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alerte alerte-erreur">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('client.password.email') }}">
            @csrf

            <label for="email">Adresse email</label>

            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            @error('email')
                <p class="erreur">{{ $message }}</p>
            @enderror

            <button type="submit">
                Envoyer le lien de réinitialisation
            </button>
        </form>

        <a class="lien-retour" href="{{ url('/') }}">
            Retour à la connexion
        </a>

    </div>

</body>

</html>
