<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bulletin de Notes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }

        h1,
        h5 {
            text-align: center;
            color: #333;
        }

        .list-group {
            list-style: none;
            padding: 0;
        }

        .list-group-item {
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f9f9f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>
    <h1>Bulletin de Notes</h1>
    <p style="text-align: center;">Imprimé le : {{ now()->format('d/m/Y') }}</p>

    <div class="card-body bg-white">
        <div class="mb-4">
            <h5 class="font-weight-bold">Informations Générales</h5>
            <ul class="list-group">
                <li class="list-group-item"><strong>ID Bulletin:</strong> {{ $id }}</li>
                <li class="list-group-item"><strong>Nom:</strong> {{ $nomE }}</li>
                <li class="list-group-item"><strong>Prénom:</strong> {{ $prenomE }}</li>
                <li class="list-group-item"><strong>Classe:</strong> {{ $classeE }}</li>
                <li class="list-group-item"><strong>Semestre:</strong> {{ $semm }}</li>
                <li class="list-group-item"><strong>Année Scolaire:</strong> {{ $annee }}</li>
            </ul>
        </div>

        <div class="table-responsive">
            <h5 class="font-weight-bold">Détails des Notes</h5>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Matières</th>
                        <th>Coefficient</th>
                        <th>Note</th>
                        <th>Observation</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalNotesPonderees = 0;
                        $totalCoefficients = 0;
                    @endphp
                    @foreach ($contenirs as $contenir)
                        @php
                            $note = $contenir->note;
                            $coefficient = $contenir->matiere->coefficients->coefficient ?? 1; // Par défaut, coefficient = 1
                            $totalNotesPonderees += $note;
                            $totalCoefficients += $coefficient;
                        @endphp
                        <tr>
                            <td>{{ $contenir->matiere->matiere }}</td>
                            <td>{{ $coefficient }}</td>
                            <td>{{ $note }}</td>
                            <td>{{ $contenir->observation }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="footer">
            <h5>Moyenne Générale :
                <strong>
                    {{ $totalCoefficients > 0 ? number_format($totalNotesPonderees / $totalCoefficients, 2) : 'N/A' }}
                </strong>
            </h5>
        </div>
    </div>
</body>

</html>
