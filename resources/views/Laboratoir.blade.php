<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Médical - Cabinet Médical</title>
    <!-- Liens vers les fichiers CSS de Bootstrap -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .navbar {
            height: 55px;
        }
        .custom-sidebar {
            margin-top: 55px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background-color: #343a50; /* Couleur de fond du sidebar */
            color: white; /* Couleur du texte */
            padding-top: 3rem;
        }
        .custom-main-content {
            margin-left: 250px; /* Ajuster cette valeur en fonction de la largeur du sidebar */
            padding: 2rem;
        }
        .custom-card {
            background-color: blue;
            color: white; /* Couleur du texte */
        }
        .nav-link {
            color: #6cd14d;
        }
        @media (max-width: 992px) {
            .custom-sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }
            .custom-main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="logo">
        <a href=""><svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
        </svg></a>
        <a href="">
            <span class="appname" style="color:#c2d2eb;"> DOCTOR'S </span> <span class="appname" style="color: #fffefe;"> OFFICE </span>
        </a>
    </div>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                @if(Auth()->check())
                    <button>
                        <a href="{{Route('profilepage')}}"> <i class="fa-solid fa-circle-user"></i>  {{Auth::user()->name}}</a>
                    </button>
                @endif
            </li>
        </ul>
    </div>
</nav>
<div class="d-flex flex-column flex-lg-row">
    <nav class="custom-sidebar">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('calculanalyselab')}}"><i class="fas fa-users"></i> Liste des demandes laboratoire non validées</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('calculdemandevalideranal')}}"><i class="fas fa-users"></i> Liste des demandes laboratoire validées</a>
            </li>
        </ul>
    </nav>
    <div class="custom-main-content flex-grow-1">
        <div class="container mt-4">
            <div class="text-center mb-4">
                <h2>Bienvenue chez laboratoire d'analyse</h2>
                <p>Ici vous pouvez gérer tous vos services.</p>
            </div>
            <div class="col-md-4">
                <div class="card card-single bg-light text-center">
                    <div class="card-body">
                        <h1>{{$nbrdemandeanalyse}}</h1>
                        <span>les Demandes</span>
                    </div>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-md-2 g-4">
            </div>
        </div>
    </div>
</div>
<!-- Liens vers les fichiers JS de Bootstrap -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
