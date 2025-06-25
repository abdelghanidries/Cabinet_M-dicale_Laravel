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
        <h1>Centre d'imagerie

        </h1>
        <form   action="{{route('rdvimgriemed')}}" method="post">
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
                            <input type="checkbox" class="form-check-input" id="IRM" name="IRM" {{ old('IRM') ? 'checked' : '' }}>
                            <label class="form-check-label" for="IRM">IRM (Imagerie par Résonance Magnétique) </label>
                        </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="Tomodensitométrie" name="Tomodensitométrie" {{ old('Tomodensitométrie') ? 'checked' : '' }}>
                <label class="form-check-label" for="Tomodensitométrie">Tomodensitométrie (scanner CT ou TDM)</label>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="Échographie" name="Échographie" {{ old('Échographie') ? 'checked' : '' }}>
                <label class="form-check-label" for="Échographie">Échographie (Ultrasons)</label>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="Médecine_nucléaire" name="Médecine_nucléaire" {{ old('Médecine_nucléaire') ? 'checked' : '' }}>
                <label class="form-check-label" for="Médecine_nucléaire">Médecine nucléaire</label>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="Radiologie_interventionnelle" name="Radiologie_interventionnelle" {{ old('Radiologie_interventionnelle') ? 'checked' : '' }}>
                <label class="form-check-label" for="Radiologie_interventionnelle">Radiologie interventionnelle</label>
            </div>

            <button type="submit" class="btn btn-primary">Soumettre</button>
        </form>
    </div>

    <!-- Inclusion de Bootstrap JS (optionnel si vous n'utilisez pas les fonctionnalités JavaScript de Bootstrap) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
