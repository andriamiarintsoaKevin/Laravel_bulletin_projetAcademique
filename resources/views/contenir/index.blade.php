@extends('layouts.go')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Bulletin') }}
                            </span>
                            <button class="btn btn-sm btn-success" id="btnPrint" style="position: relative; left: 45%;"> <i
                                    class='bx bx-printer'></i> Imprimer</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                Retour</a>
                            <div class="float-right">
                                <a href="{{ route('contenirs.create') }}" class="btn btn-primary btn-sm float-right"
                                    data-placement="left">
                                    {{ __('Ajouter un note') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <div class="card-body bg-white">
                        <div class="mb-4">
                            <h5 class="font-weight-bold">Informations Générales</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><strong>ID Bulletin:</strong> {{ $maxIdB }}</li>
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
                                <thead class="thead-light">
                                    <tr>
                                        <th>Matières</th>
                                        <th>coefficient</th>
                                        <th>Note</th>
                                        <th>Observation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contenirs as $contenir)
                                        <tr>
                                            <td>{{ $contenir->matiere->matiere }}</td>
                                            <td id="coe">{{ $contenir->matiere->coefficients->coefficient }}</td>
                                            <td id="moy">{{ $contenir->note }}</td>
                                            <td>{{ $contenir->observation }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div>
                            Moyenne générale : <span id="moyenne"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .custom-card-body {
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .custom-card-body h5 {
            color: #333;
            margin-bottom: 15px;
        }

        .list-group-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 5px;
        }

        .custom-table {
            margin-top: 20px;
            border: 1px solid #ddd;
        }

        .custom-table th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
        }

        .custom-table td {
            padding: 10px;
            vertical-align: middle;
        }

        .custom-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .custom-table tr:hover {
            background-color: #f1f1f1;
        }
    </style>
    <script>
        var btnPrint = document.querySelector('#btnPrint');
        var crdb = document.querySelector('.card-body');

        btnPrint.addEventListener("click", () => {
            var printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Impression</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            margin: 20px;
                            color: #333;
                        }
                        h5 {
                            font-size: 18px;
                            font-weight: bold;
                            margin-bottom: 15px;
                        }
                        ul {
                            list-style: none;
                            padding: 0;
                        }
                        ul li {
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
                        th, td {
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
                        .header {
                            text-align: center;
                            margin-bottom: 20px;
                        }
                        .header h1 {
                            font-size: 24px;
                            margin: 0;
                        }
                        .header p {
                            font-size: 14px;
                            margin: 0;
                            color: #666;
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>Bulletin de note</h1>
                        <p>Imprimé le : ${new Date().toLocaleDateString()}</p>
                    </div>
                    ${crdb.innerHTML}
                </body>
            </html>
        `);
            printWindow.document.close();
            printWindow.print();
        });

        function calculerMoyenne() {
            // Récupérer toutes les lignes du tableau
            var rows = document.querySelectorAll('tbody tr');

            // Initialiser les totaux
            var totalNotesPonderees = 0;
            var totalCoefficients = 0;

            // Parcourir chaque ligne pour extraire les données
            rows.forEach(row => {
                // Récupérer la note et le coefficient
                var note = parseFloat(row.querySelector('#moy').textContent) || 0;
                var coefficient = parseFloat(row.querySelector('#coe').textContent) || 0;

                // Ajouter à la somme des notes pondérées et des coefficients
                totalNotesPonderees += note;
                totalCoefficients += coefficient;
            });

            // Calculer la moyenne
            var moyenne = totalCoefficients > 0 ? (totalNotesPonderees / totalCoefficients).toFixed(2) : 0;

            // Afficher la moyenne (par exemple dans une alerte ou dans un élément HTML)
            document.getElementById('moyenne').textContent = moyenne;

            // Si vous voulez afficher la moyenne dans un élément HTML, décommentez la ligne suivante :
            // document.getElementById('moyenne').textContent = moyenne;
        }

        // Appeler la fonction pour calculer la moyenne au chargement de la page ou à un événement spécifique
        calculerMoyenne();
    </script>
@endsection
