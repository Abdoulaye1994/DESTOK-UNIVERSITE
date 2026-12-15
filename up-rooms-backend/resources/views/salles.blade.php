<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des salles - UP-ROOMS</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #0B6E4F; padding-bottom: 10px; }
        .header h1 { color: #0B6E4F; margin: 0; font-size: 20px; }
        .header p { margin: 5px 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #0B6E4F; color: white; padding: 10px; text-align: left; font-size: 11px; }
        td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Université de Parakou - UP-ROOMS</h1>
        <p>Liste officielle des salles de cours et amphithéâtres</p>
        <p>Généré le : {{ date('d/m/Y à H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom de la salle</th>
                <th>Code</th>
                <th>Type</th>
                <th>Capacité</th>
                <th>Bâtiment / Zone</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salles as $index => $salle)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $salle->nom }}</strong></td>
                <td>{{ $salle->code }}</td>
                <td>{{ $salle->type }}</td>
                <td>{{ $salle->capacite }} places</td>
                <td>{{ $salle->batiment }}</td>
                <td>{{ ucfirst($salle->statut) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Document généré automatiquement par le système UP-ROOMS — Service de la Gestion des Emplois du Temps
    </div>
</body>
</html>