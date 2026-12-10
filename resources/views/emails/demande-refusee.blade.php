<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Refus de votre demande de branchement d'eau</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f7fb; font-family:Arial, Helvetica, sans-serif; color:#0f172a;">

    {{-- Texte d'aperçu affiché dans la boîte de réception --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; font-size:1px; line-height:1px; color:#f4f7fb;">
        Votre demande de branchement d'eau n° {{ $dossier->NumDossier }} n'a pas pu être acceptée.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background-color:#f4f7fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:600px; background-color:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 8px 24px rgba(7,55,99,0.12);">

                    {{-- En-tête --}}
                    <tr>
                        <td style="background-color:#0b5394; padding:28px 32px;">
                            <p
                                style="margin:0; font-size:13px; font-weight:bold; letter-spacing:2px; text-transform:uppercase; color:#f9c78f;">
                                JIRAMA
                            </p>
                            <h1
                                style="margin:8px 0 0; font-size:22px; line-height:1.3; font-weight:bold; color:#ffffff;">
                                Décision sur votre demande de branchement d'eau
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f58220; height:4px; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>

                    {{-- Corps --}}
                    <tr>
                        <td style="padding:32px;">

                            <p style="margin:0 0 16px; font-size:18px; font-weight:bold; color:#0f172a;">
                                Bonjour {{ $dossier->Nom }},
                            </p>

                            <p style="margin:0 0 24px; font-size:15px; line-height:1.7; color:#334155;">
                                Après examen de votre dossier, nous sommes au regret de vous informer que votre demande
                                de branchement d'eau <strong>n'a pas pu être acceptée</strong>.
                            </p>

                            {{-- Numéro de dossier --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="margin-bottom:20px; background-color:#f1f5f9; border-radius:12px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p
                                            style="margin:0 0 4px; font-size:12px; font-weight:bold; letter-spacing:1px; text-transform:uppercase; color:#64748b;">
                                            Numéro de dossier
                                        </p>
                                        <p style="margin:0; font-size:18px; font-weight:bold; color:#0b5394;">
                                            {{ $dossier->NumDossier }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Motif du refus --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="margin-bottom:28px; background-color:#fef2f2; border-left:4px solid #dc2626; border-radius:8px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p
                                            style="margin:0 0 6px; font-size:12px; font-weight:bold; letter-spacing:1px; text-transform:uppercase; color:#991b1b;">
                                            Motif du refus
                                        </p>
                                        <p style="margin:0; font-size:15px; line-height:1.7; color:#7f1d1d;">
                                            {!! nl2br(e($motif)) !!}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Suite possible --}}
                            <p style="margin:0 0 8px; font-size:15px; font-weight:bold; color:#0f172a;">
                                Que faire maintenant ?
                            </p>
                            <p style="margin:0 0 24px; font-size:15px; line-height:1.7; color:#334155;">
                                Si vous pensez qu'une information ou une pièce justificative manquait à votre dossier,
                                vous pouvez corriger la situation puis déposer une nouvelle demande. Pour toute question
                                sur ce refus, rapprochez-vous de votre agence en rappelant votre numéro de dossier.
                            </p>

                            <p style="margin:0 0 24px; font-size:15px; line-height:1.7; color:#334155;">
                                Nous vous remercions de votre compréhension et de l'intérêt que vous portez à nos
                                services.
                            </p>

                            <p style="margin:0; font-size:15px; line-height:1.7; color:#334155;">
                                Cordialement,<br>
                                <strong style="color:#0b5394;">JIRAMA</strong> – Service de traitement des demandes de
                                branchement d'eau
                            </p>
                        </td>
                    </tr>

                    {{-- Pied de page --}}
                    <tr>
                        <td style="background-color:#f8fafc; border-top:1px solid #e2e8f0; padding:20px 32px;">
                            <p style="margin:0; font-size:12px; line-height:1.6; color:#94a3b8; text-align:center;">
                                Ceci est un message automatique, merci de ne pas y répondre directement.<br>
                                © {{ date('Y') }} JIRAMA · Tous droits réservés
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
