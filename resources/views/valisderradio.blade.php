<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page avec Notification et Formulaire</title>
    <!-- Inclusion de Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Inclusion de FontAwesome pour les icônes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <!-- Icône de notification -->
        <div class="row justify-content-end">
            <div class="col-auto">
                <a href="#" class="text-dark">
                    <i class="fas fa-bell fa-2x"></i> <!-- Icône de notification -->
                </a>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="row mt-4">
            <div class="col-md-6 offset-md-3">
                <form action="{{ route('radio.update', ['id' => $radio->id]) }}" method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <h2 class="mb-4">Formulaire d'ajout des radios</h2>
                    <div class="form-group">
                        <label for="iddoctor">Identifiant du docteur</label>
                        <input type="text" class="form-control" id="iddoctor" name="iddoctor" value="{{ $radio->iddoctor }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nomadoctor">Nom du docteur</label>
                        <input type="text" class="form-control" id="nomadoctor" name="nomadoctor" value="{{ $radio->nomdoctor }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="idpatient">Identifiant du patient</label>
                        <input type="text" class="form-control" id="idpatient" name="idpatient" value="{{ $radio->idpatient }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nompatient">Nom du patient</label>
                        <input type="text" class="form-control" id="nompatient" name="nompatient" value="{{ $radio->nompatient }}" readonly>
                    </div>

                    @if ($radio->IRM === 'oui')
                        <div class="form-group">
                            <label for="IRM">Ajouter un IRM :</label>
                            <input type="file" class="form-control-file" id="IRM" name="IRM">
                        </div>
                    @endif

                    @if ($radio->Tomodensitométrie === 'oui')
                        <div class="form-group">
                            <label for="Tomodensitométrie">Ajouter Tomodensitométrie :</label>
                            <input type="file" class="form-control-file" id="Tomodensitométrie" name="Tomodensitométrie">
                        </div>
                    @endif

                    @if ($radio->Échographie === 'oui')
                        <div class="form-group">
                            <label for="Échographie">Ajouter une Échographie :</label>
                            <input type="file" class="form-control-file" id="Échographie" name="Échographie">
                        </div>
                    @endif

                    @if ($radio->Médecine_nucléaire === 'oui')
                        <div class="form-group">
                            <label for="Médecine_nucléaire">Ajouter une Médecine nucléaire :</label>
                            <input type="file" class="form-control-file" id="Médecine_nucléaire" name="Médecine_nucléaire">
                        </div>
                    @endif

                    @if ($radio->Radiologie_interventionnelle === 'oui')
                        <div class="form-group">
                            <label for="Radiologie_interventionnelle">Ajouter une Radiologie interventionnelle :</label>
                            <input type="file" class="form-control-file" id="Radiologie_interventionnelle" name="Radiologie_interventionnelle">
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary">Soumettre</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Inclusion de Bootstrap JS (optionnel si vous n'utilisez pas les fonctionnalités JavaScript de Bootstrap) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
