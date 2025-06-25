<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Analyses Médicales</title>
    <!-- Inclure les fichiers CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2>Espace des demandes non valider</h2>
        <p>Nombre de demande : {{ $countOuiOrNon }}</p>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID analyse</th>
                        <th>ID Doctor</th>
                        <th>Nom Doctor</th>
                        <th>ID Patient</th>

                        <th>Nom du Patient</th>
                        <th>Globules Rouges</th>
                        <th>Teneur en Hémoglobine</th>
                        <th>Hématocrite</th>
                        <th>Globules Blancs</th>
                        <th>Formule Leucocytaire</th>
                        <th>Plaquettes</th>
                        <th>Ajouter une analyse<th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($listeanalpat as $lap)
                    <tr>
                        <td>{{ $lap->id }} </td>
                        <td>{{ $lap->iddoctor }}</td>
                        <td>{{ $lap->nomdoctor }}</td>
                        <td>{{ $lap->idpatient }}</td>
                        <td>{{ $lap->nompatient }}</td>
                        <td>{{ $lap->globules_rouges }}</td>
                        <td>{{ $lap->teneur_hemoglobine }}</td>
                        <td>{{ $lap->hematocrite }}</td>
                        <td>{{ $lap->globules_blancs }}</td>
                        <td>{{ $lap->formule_leucocytaire }}</td>
                        <td>{{ $lap->plaquettes }}</td>

                        <td>

                            <a href="{{ route('analyses.edit', $lap->id) }}" class="btn btn-primary btn-sm">valider analyse</a>

                    </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Inclure le script JavaScript de Bootstrap (optionnel si vous n'utilisez pas les fonctionnalités JavaScript de Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
