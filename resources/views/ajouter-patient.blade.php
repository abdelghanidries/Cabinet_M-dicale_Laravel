<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page des patients</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   
    <link rel="icon" type="image/png" href="{{ asset('icon/calendrier.png') }}">

</head>
<body class="antialiased">
<header class="bg-primary text-white py-4">
<div class="logo"> 
            <a href=""><svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="">
            <span class="appname" style="color:#c2d2eb;"> DOCTOR'S </span> <span class="appname" style="color: #fffefe;"> OFFICE </span>
            </a>
        </div>
        <div class="container text-center">
        <img src="{{ asset('icon/calendrier.png') }}" width="50px" hight="50px">

            <h3 class="mb-0">Gestion des patients</h3>
        </div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('home')}}"><i class="fa-sharp fa-solid fa-house-chimney"></i> Accueil </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form action="{{route('ajouter')}}" method="post" class="bg-white p-4 border">
                @csrf
                <h1 class="mb-4">Ajouter un patient</h1>
                <div class="form-group">
                    <label for="patient-nom">Nom Patient</label>
                    <input id="patient-nom" name="patient-nom" value="{{old('patient-nom')}}" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <label for="patient-prenom">Prenom Patient</label>
                    <input id="patient-prenom" name="patient-prenom" value="{{old('patient-prenom')}}" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <label for="patient-Num">Numero telephone patient</label>
                    <input id="patient-Num" name="patient_num" value="{{old('patient_num')}}" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <label for="patient-email">Email Patient</label>
                    <input id="patient-email" name="patient-email" value="{{old('patient-email')}}" type="email" class="form-control">
                </div>
                <div class="form-group">
                    <label for="patient-date">Date Naissance Patient</label>
                    <input id="patient-date" name="patient-date" value="{{old('patient-date')}}" type="date" class="form-control">
                </div>
                <div class="form-group">
                    <label for="patient-adresse">Adresse Patient</label>
                    <input id="patient-adresse" name="patient-adresse" value="{{old('patient-adresse')}}" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Ajouter <i class="fa-solid fa-plus"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="card-title mb-4">Liste des patients :</h3>
                    <div class="table-responsive overflow-auto mt-4"> <!-- Ajout de la marge en haut -->
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Prenom</th>
                                    <th scope="col">Numero telephone</th>
                                    <th scope="col">Adresse e-mail</th>
                                    <th scope="col">Date de naissance</th>
                                    <th scope="col">Adresse</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- @if(isset($patients) && count($patients)>0) -->
                                    @foreach ($patients as $patient)
                                        <tr>
                                            <td>{{$patient['nom']}}</td>
                                            <td>{{$patient['prenom']}}</td>
                                            <td>{{$patient['patient_num']}}</td>
                                            <td>{{$patient['email']}}</td>
                                            <td>{{$patient['date_naissance']}}</td>
                                            <td>{{$patient['adresse']}}</td>
                                            <td>
                                                <a href="{{route('patients.edit', $patient->id)}}" class="btn btn-primary btn-sm"><i class="fa-regular fa-pen-to-square"></i></a>
                                                <form class="d-inline" action="{{route('patients.destroy', $patient->id)}}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" type="submit"><i class="fa-solid fa-trash"></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                <!-- @else
                                    <tr><td colspan="7"><strong>La liste est vide</strong></td></tr>
                                @endif -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center mt-5">
    <p>Cabinet médical</p>
</footer>

<!-- Bootstrap JS (optional) -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
