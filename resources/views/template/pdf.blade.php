<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire </title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        /* HEADER */
        .header {
            width: 100%;
            border-bottom: 3px solid #d00000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .logo {
            float: left;
            width: 20%;
        }

        .logo img {
            width: 100px;
        }

        .company {
            float: right;
            width: 75%;
            text-align: right;
        }

        .company h2 {
            margin: 0;
            color: #d00000;
        }

        .clear {
            clear: both;
        }

        /* TITLE */
        .title {
            text-align: center;
            margin: 20px 0;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px;
        }

        th {
            background: #f5f5f5;
            text-align: left;
            width: 35%;
        }

        /* FOOTER */
        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #666;
        }

        .signature {
            margin-top: 40px;
            width: 100%;
        }

        .signature div {
            width: 45%;
            display: inline-block;
            text-align: center;
        }

        .signature p {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo">
            <img src="{{asset('assets/img/logo.png') }}" alt="Logo">
        </div>

        <div class="company">
            <h2>BIM-SA</h2>
            <p>Formulaire </p>
            <p>Date : {{ \Carbon\Carbon::parse($formulaire->date)->format('d/m/Y') }}</p>
        </div>

        <div class="clear"></div>

    </div>
    <!-- TITLE -->
    <div class="title">
        Détails du formulaire
    </div>

    <!-- TABLE INFO -->
    <table>
        <tr>
            <th>Ordonnateur</th>
            <td>{{ $formulaire->utilisateur->nom }} {{ $formulaire->utilisateur->prenom }}</td>
        </tr>

        <tr>
            <th>Nom & Prénoms</th>
            <td>{{ $formulaire->noms_prenoms }}</td>
        </tr>

        <tr>
            <th>Code GE</th>
            <td>{{ $formulaire->code_ge }}</td>
        </tr>

        <tr>
            <th>Montant</th>
            <td>{{ number_format($formulaire->montant, 0, ',', ' ') }} FCFA</td>
        </tr>

        <tr>
            <th>Taux</th>
            <td>{{ $formulaire->taux }} %</td>
        </tr>

        <tr>
            <th>Durée</th>
            <td>{{ $formulaire->duree }} mois</td>
        </tr>

        <tr>
            <th>Probabilité probable</th>
            <td>{{ number_format($formulaire->probabilite_probable, 2, ',', ' ') }}</td>
        </tr>

        <tr>
            <th>Probabilité réalisation</th>
            <td>{{ $formulaire->probabilite_realisation }} %</td>
        </tr>

        <tr>
            <th>Type de crédit</th>
            <td>{{ $formulaire->type_credit }}</td>
        </tr>

        <tr>
            <th>Statut</th>
            <td>{{ $formulaire->statut }}</td>
        </tr>

        <tr>
            <th>Sort de l’opération</th>
            <td>{{ $formulaire->sort_operation }}</td>
        </tr>

        <tr>
            <th>Descriptif</th>
            <td>{{ $formulaire->descriptif }}</td>
        </tr>
    </table>

    

    <!-- FOOTER -->
    <div class="footer">
        Document généré automatiquement — {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
