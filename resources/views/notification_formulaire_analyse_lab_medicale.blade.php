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
                <form action="{{ route('analyses.update', ['id' => $lap->id]) }}" method="post" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    <h2 class="mb-4">Formulaire d'Analyses Hématologiques</h2>
                    <div class="form-group">
                        <label for="iddoctor">identifiant de doctor</label>
                        <input type="text" class="form-control" id="iddoctor" name="iddoctor" value="{{ $lap->iddoctor }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nomadoctor">Nom de  doctor</label>
                        <input type="text" class="form-control" id="nomadoctor" name="nomadoctor" value="{{ $lap->nomdoctor }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="idpatient">id de Patient</label>
                        <input type="text" class="form-control" id="idpatient" name="idpatient" value="{{ $lap->idpatient }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="nompatient">Nom de Patient</label>
                        <input type="text" class="form-control" id="nompatient" name="nompatient" value="{{ $lap->nompatient }}" readonly>
                    </div>

                    @if ($lap->globules_rouges === 'oui')
                    <div class="form-group">
                        <label for="globules_rouges">Numération des globules rouges (hématies)</label>
                        <input type="text" class="form-control" id="globules_rouges" name="globules_rouges" >
                    </div>
                @else
                    <div class="form-group">
                        <label for="globules_rouges">Numération des globules rouges (hématies)</label>
                        <input type="text" class="form-control" id="globules_rouges" name="globules_rouges"  value="{{ $lap->globules_rouges }} "readonly>
                    </div>
                @endif



                     @if ( $lap->teneur_hemoglobine === 'oui')
                    <div class="form-group">
                        <label for="teneur_hemoglobine">Teneur en hémoglobine</label>
                        <input type="text" class="form-control" id="teneur_hemoglobine" name="teneur_hemoglobine">
                    </div>
                    @else
                    <div class="form-group">
                        <label for="teneur_hemoglobine">Teneur en hémoglobine</label>
                        <input type="text" class="form-control" id="teneur_hemoglobine" name="teneur_hemoglobine" value="{{ $lap->teneur_hemoglobine }}" readonly>
                    </div>
                    @endif
                    @if ( $lap->hematocrite === 'oui')
                    <div class="form-group">
                        <label for="hematocrite">Hématocrite</label>
                        <input type="text" class="form-control" id="hematocrite" name="hematocrite">
                    </div>
                    @else
                    <div class="form-group">
                        <label for="hematocrite">Hématocrite</label>
                        <input type="text" class="form-control" id="hematocrite" name="hematocrite" value="{{ $lap->hematocrite }}" readonly>
                    </div>
                    @endif

                    @if ( $lap->globules_blancs === 'oui')
                    <div class="form-group">
                        <label for="globules_blancs">Numération des globules blancs</label>
                        <input type="text" class="form-control" id="globules_blancs" name="globules_blancs">
                    </div>
                    @else
                    <div class="form-group">
                        <label for="globules_blancs">Numération des globules blancs</label>
                        <input type="text" class="form-control" id="globules_blancs" name="globules_blancs" value="{{ $lap->globules_blancs }}" readonly>
                    </div>
                    @endif
                    @if ( $lap->formule_leucocytaire === 'oui')
                    <div class="form-group">
                        <label for="formule_leucocytaire">Formule leucocytaire</label>
                        <input type="text" class="form-control" id="formule_leucocytaire" name="formule_leucocytaire">
                    </div>
                    @else
                    <div class="form-group">
                        <label for="formule_leucocytaire">Formule leucocytaire</label>
                        <input type="text" class="form-control" id="formule_leucocytaire" name="formule_leucocytaire" value="{{ $lap->formule_leucocytaire }}" readonly>
                    </div>
                    @endif
                    @if ( $lap->plaquettes === 'oui')
                    <div class="form-group">
                        <label for="plaquettes">Numération des plaquettes</label>
                        <input type="text" class="form-control" id="plaquettes" name="plaquettes">
                    </div>
                    @else
                    <div class="form-group">
                        <label for="plaquettes">Numération des plaquettes</label>
                        <input type="text" class="form-control" id="plaquettes" name="plaquettes" value="{{ $lap->plaquettes }}" readonly>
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
