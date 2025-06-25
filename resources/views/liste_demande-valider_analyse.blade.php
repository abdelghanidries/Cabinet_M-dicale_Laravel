<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Analyses Médicales</title>
    <!-- Inclure les fichiers CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        <style>
    #success-alert {
        position: relative;
        padding-right: 50px;
    }
    #progress-bar {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background-color: green;
        transition: width 15s linear;
    }
    </style>
    </style>
</head>

<body>

    @if(session('valider'))
    <div id="success-alert" class="alert alert-success">
        {{ session('valider') }}
        <div id="progress-bar" class="progress-bar"></div>
    </div>



@endif
    <div class="container">
        <h1>Espace des demandes valider</h1>
        <h2>Nombre de demande valider: {{ $countNotOui }}</h2>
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

                    </tr>
                </thead>
                <tbody>
                    @foreach ($analysesSansOui as $lap)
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


                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var alert = document.getElementById('success-alert');
            var progressBar = document.getElementById('progress-bar');

            // Réduire progressivement la largeur de la barre de progression
            setTimeout(function() {
                progressBar.style.width = '0%';
            }, 100);

            // Faire disparaître l'alerte après 15 secondes
            setTimeout(function() {
                alert.style.display = 'none';
            }, 15000);
        });
    </script>

    <!-- Inclure le script JavaScript de Bootstrap (optionnel si vous n'utilisez pas les fonctionnalités JavaScript de Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
