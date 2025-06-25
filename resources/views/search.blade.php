<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de la recherche</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Résultats de la recherche</h1>
    @if($doctors->isEmpty())
        <div class="alert alert-warning" role="alert">
            Aucun médecin trouvé pour cette spécialité.
        </div>
    @else
        <div class="row">
            @foreach($doctors as $doctor)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Dr. {{ $doctor->name }}</h3>
                            <p class="card-text"><strong>Spécialité:</strong> {{ $doctor->speciality }}</p>
                            <a href="{{ route('calen') }}" class="btn btn-primary">Prendre rendez-vous</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
