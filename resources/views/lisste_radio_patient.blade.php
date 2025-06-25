<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Analyses Médicales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        .table tbody tr:hover {
            background-color: #f1f1f1;
        }
        .table thead th:last-child, .table tbody td:last-child {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="text-center mb-4">
            <h2>Liste des radios</h2>
            <h3>Nombre de demandes : {{$countOuiOrNon}}</h3>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>ID Radio</th>
                        <th>ID Doctor</th>
                        <th>Nom Doctor</th>
                        <th>ID Patient</th>
                        <th>Nom du Patient</th>
                        <th>IRM (Imagerie par Résonance Magnétique)</th>
                        <th>Tomodensitométrie (scanner CT ou TDM)</th>
                        <th>Échographie (Ultrasons)</th>
                        <th>Médecine nucléaire</th>
                        <th>Radiologie interventionnelle</th>
                        <th>Ajouter un radio</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($listeimagerie as $radio)
                    <tr>
                        <td>{{ $radio->id }}</td>
                        <td>{{ $radio->iddoctor }}</td>
                        <td>{{ $radio->nomdoctor }}</td>
                        <td>{{ $radio->idpatient }}</td>
                        <td>{{ $radio->nompatient }}</td>
                        <td>{{ $radio->IRM }}</td>
                        <td>{{ $radio->Tomodensitométrie }}</td>
                        <td>{{ $radio->Échographie }}</td>
                        <td>{{ $radio->Médecine_nucléaire }}</td>
                        <td>{{ $radio->Radiologie_interventionnelle }}</td>
                        <td>
                            <a href="{{ route('radio.edit', $radio->id) }}" class="btn btn-primary btn-sm">Ajouter</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
