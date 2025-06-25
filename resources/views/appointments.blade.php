<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Rendez-vous</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-dark .navbar-nav .nav-link {
    color: #ffffff; }
.navbar-dark .navbar-nav .nav-link:hover {
    color: #dcdcdc; 
}
        .container {
            max-width: 600px;
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .navbar{
            width: 100%;
            position: fixed;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        .btn-primary {
            width: 100%;
            font-size: 16px;
            padding: 12px;
        }
        .card{
          background: #007bff;

        }
        span{

            color:green;
        }
        .custom-sidebar {
            margin-top: 55px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background-color: #343a50;
            color: white;
            padding-top: 3rem;
        }

        .custom-main-content {
            margin-left: 250px;
            padding: 2rem;
        }

        .custom-card {
            background-color: blue;
            color: white;
        }

        .nav-link {
            color: #6cd14d;
        }

        @media (max-width: 768px) {
            .custom-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .custom-main-content {
                margin-left: 0;
            }
        }

        @media (min-width: 768px) {
            .navbar .navbar-collapse {
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>
<div class="amin">


<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="logo">
        <a href="">
            <svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
        <a href="">
            <span class="appname" style="color:#c2d2eb;">DOCTOR'S</span> <span class="appname" style="color: #fffefe;">OFFICE</span>
        </a>
    </div>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('afficher.liste.patients')}}">Gestion des patients</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{route('ajouter_event')}}"><i class="fa-sharp fa-regular fa-timer"></i> Ajouter des rendez-vous</a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="{{route('home')}}">Accueil <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dossiermedicale.index')}}"><i class="fa-solid fa-list"></i> Dossiers</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Déconnexion') }}</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</nav>
<nav class="custom-sidebar">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link active" href="{{route('doctor.dashboard')}}"> <i class="fas fa-home"></i> Accueil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('afficher.liste.patients')}}"><i class="fas fa-users"></i> Gestion des patients</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dossiermedicale.index')}}"><i class="fa-solid fa-folder"></i> Dossier médical</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('ajouter_event')}}"><i class="fas fa-calendar-alt"></i> Ajouter des rendez-vous</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('appointments')}}"><i class="fas fa-calendar-alt"></i> liste des rendez-vous</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('calen')}}"><i class="fas fa-calendar-alt"></i> voir le calendre des rendez-vous</a>
        </li>
        
    </ul>
</nav><br><br>

</div>
    <div class="container mt-9">
        <h1 class="mb-8">Liste des Rendez-vous</h1>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Nom du médecin</th>
                    <th scope="col">Spécialité</th>
                    <th scope="col">Date et Heure du Rendez-vous</th>
                    <th scope="col">nom de patient</th>
                    <th scope="col">date de naissance de patient</th>
                

                    <!-- Ajoutez d'autres colonnes si nécessaire -->
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->doctor->name }}</td>
                    <td>{{ $appointment->speciality }}</td>
                    <td>{{ $appointment->appointment_datetime }}</td>
                    <td>{{ $appointment->name_user }}</td>
                    <td>{{ $appointment->dateOfB_user }}</td>
                    <!-- Affichez d'autres données si nécessaire -->
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Inclure les scripts JavaScript si nécessaire -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <!-- Inclure d'autres scripts JavaScript si nécessaire -->
</body>
</html>
