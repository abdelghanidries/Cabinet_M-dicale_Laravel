<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyses Hématologiques</title>
    <!-- Inclusion de Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Analyses Hématologiques</h1>
        <form   action="{{route('rdvanalabmed')}}" method="post">
            @csrf
            @if(Auth::guard('doctor')->check())
                        <div class="form-group">
                            <label for="iddoctor">identifiant de doctor</label>
                            <input type="text" class="form-control" id="iddoctor" name="iddoctor" value="{{ Auth::guard('doctor')->user()->id}}">
                        </div>
                        <div class="form-group">
                            <label for="iddoctor">Nom de doctor</label>
                            <input type="text" class="form-control" id="iddoctor" name="nomadoctor" value="{{ Auth::guard('doctor')->user()->name}}">
                        </div>
                        @endif

                        <div class="form-group">
                            <label for="idpatient">id de patient</label>
                            <input type="text" class="form-control" id="idpatient" name="idpatient" value="{{ $id }}">
                        </div>

                        <div class="form-group">
                            <label for="nompatient">Nom de patient</label>
                            <input type="text" class="form-control" id="nompatient" name="nompatient" value="{{ $name }}">
                        </div>



                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="globules_rouges" name="globules_rouges" {{ old('globules_rouges') ? 'checked' : '' }}>
                            <label class="form-check-label" for="globules_rouges">Numération des globules rouges (hématies)</label>
                        </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="hemoglobine" name="teneur_hemoglobine" {{ old('teneur_hemoglobine') ? 'checked' : '' }}>
                <label class="form-check-label" for="teneur_hemoglobine">Teneur en hémoglobine</label>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="hematocrite" name="hematocrite" {{ old('hematocrite') ? 'checked' : '' }}>
                <label class="form-check-label" for="hematocrite">Hématocrite</label>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="globules_blancs" name="globules_blancs" {{ old('globules_blancs') ? 'checked' : '' }}>
                <label class="form-check-label" for="globules_blancs">Numération des globules blancs</label>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="formule_leucocytaire" name="formule_leucocytaire" {{ old('formule_leucocytaire') ? 'checked' : '' }}>
                <label class="form-check-label" for="formule_leucocytaire">Formule leucocytaire</label>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="plaquettes" name="plaquettes" {{ old('plaquettes') ? 'checked' : '' }}>
                <label class="form-check-label" for="plaquettes">Numération des plaquettes</label>
            </div>
            <button type="submit" class="btn btn-primary">Soumettre</button>
        </form>
    </div>

    <!-- Inclusion de Bootstrap JS (optionnel si vous n'utilisez pas les fonctionnalités JavaScript de Bootstrap) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
