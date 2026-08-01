<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Matières</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .table-container {
            margin: 50px auto;
            max-width: 800px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            background-color: #007bff;
            color: #fff;
            padding: 15px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f1f1f1;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .footer {
            text-align: center;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="table-container">
        <div class="table-header">
            <i class="fas fa-book"></i> Liste des Matières
        </div>
        <table>
            <thead>
                <tr>
                    <th>Matière</th>
                    <th>Coefficient</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($matieres as $matiere)
                <tr>
                    <td>{{ $matiere->matiere }}</td>
                    <td>{{ $matiere->coefficients->coefficient }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="footer">
            &copy; {{ date('Y') }} Université Laravel. Tous droits réservés.
        </div>
    </div>
</body>

</html>