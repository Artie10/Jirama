<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Votre devis est disponible</title>
</head>

<body>
    <h2>Bonjour {{ $dossier->Nom }},</h2>

    <p>
        Nous vous informons que votre dossier de demande de branchement
        d'eau a été validé.
    </p>

    <p>
        Votre devis estimatif est désormais disponible dans votre espace client.
    </p>

    <p>
        <strong>Numéro de dossier :</strong>
        {{ $dossier->NumDossier }}
    </p>

    <h3>Récapitulatif du devis</h3>

    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr>
                <th>Prestation</th>
                <th>Quantité</th>
                <th>Unité</th>
                <th>Prix unitaire</th>
                <th>Montant</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($prestations as $prestation)
                <tr>
                    <td>{{ $prestation['Materiel'] }}</td>
                    <td>{{ number_format($prestation['Quantite'], 2, ',', ' ') }}</td>
                    <td>{{ $prestation['Unite'] }}</td>
                    <td>{{ number_format($prestation['PrixUnitaire'], 0, ',', ' ') }} Ar</td>
                    <td>{{ number_format($prestation['Montant'], 0, ',', ' ') }} Ar</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>
        <strong>Total main-d'œuvre HT :</strong>
        {{ number_format($totalHT, 0, ',', ' ') }} Ar
    </p>

    <p>
        <strong>TVA (20 %) :</strong>
        {{ number_format($tva, 0, ',', ' ') }} Ar
    </p>

    <h3>
        Montant total estimatif TTC :
        {{ number_format($totalTTC, 0, ',', ' ') }} Ar
    </h3>

    <p>
        Vous pouvez consulter votre devis détaillé depuis votre espace client.
    </p>

    <p>
        Cordialement,<br>
        JIRAMA – Service de traitement des demandes de branchement d'eau
    </p>
</body>

</html>
