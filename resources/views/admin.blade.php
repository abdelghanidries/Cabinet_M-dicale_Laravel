<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace administrateur - Cabinet médical</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-tY9Ma8WXah+ukStbB0pqtxEdOo+rvCzOyWGJasXsq4NsVK57zdNiEZM8MtljQVf5hI6lFBUmQoAa7B1YF+ih2Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
      
        .nav-link {
            margin: 10px 10px;
        }
        .card {
            margin-bottom: 20px;
            transition: box-shadow 0.3s;
        }
        .card:hover {
            box-shadow: 0 0 10px rgba(0, 0, 255, 0.5);
        }
        html,body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        .wrapper {
            min-height: 100%;
            display: flex;
            flex-direction: column;
        }
        .content {
            flex: 1;
        }


        .green-card {
        background-color: #007bff;
        color: #fff;
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        margin-bottom: 20px;
        height: 100px; 
    }
    .green-card:hover{
        background-color: blue;
    }
    .green-card a {
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        display: block;
        margin-top: 10px;
    }
        footer {
            text-align: center;
            background-color: #f8f9fa;
            padding: 20px 0;
            position: fixed;
            bottom: 0;
            width: 100%;; 
        }
        .navbar-dark .navbar-nav .nav-link {
    color: white;
}

    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary justify-content-between">
    <div class="container">
        <a class="navbar-brand" href="#">
            <div class="profile-icon"></div>
            <i class="fa-solid fa-circle-user"></i>
            <span class="profile-name">
                @if(Auth::guard('admin')->check())
                    {{ Auth::guard('admin')->user()->name}}
                @endif
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{route('home')}}"><i class="fa-sharp fa-solid fa-house-chimney"></i> Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('dossiermedicale.index')}}"><i class="fa-solid fa-folder"></i> dossierP</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('gestion-rdv')}}"><i class="fa-sharp fa-regular fa-timer"></i> Gestion des rendez-vous</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('afficher.liste.patients')}}">  Gestion des patients</a>
                </li>
            </ul>
        </div>
        <div class="ml-auto">
            @if(Auth::guard('admin')->check())
                <form class="deconnexion" method="post" action="{{ route('logout') }}">
                    {{ csrf_field() }}
                    <button type="submit" class="btn btn-danger"><i class="fa-sharp fa-solid fa-arrow-left-from-bracket"></i> Déconnexion</button>
                </form>
            @endif
        </div>
    </div>
</nav>

<main class="container my-5">
    <h2>Bienvenue dans l'espace administrateur</h2>
    <p>ici  Vous pouvez  gérer la cabinet.</p>


    <div class="row">
    <div class="col-md-3">
        <div class="green-card">
        
            <a href="{{route('doctor.dashboard')}}">
            <i class="fas fa-user-md fa-3x"></i><br>
            medecin
            </a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="green-card">
        <a href="{{route('laboratoire')}}"> 
            
            <i class="fas fa-microscope fa-3x"></i><br>
            Biologistes
           </a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="green-card">
        <a href=" {{route('imagerier')}}">
            
            <i class="fas fa-x-ray fa-3x"></i><br>
            Radiographie
            </a>
            
        </div>
    </div>
    <div class="col-md-3">
        <div class="green-card">
        <a href="{{route('service')}}">
            
            <i class="fas fa-cogs fa-3x"></i><br>
             
            Autres Services
           </a>
        </div>
    </div>
</div>

<div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informations des médecins</h5>
                        <p class="card-text">Gérez les informations des médecins de votre cabinet.</p>
                        <a href="{{ route('medecin_admin') }}" class="btn btn-primary"><i class="fas fa-user-md"></i> Accéder</a>
                        @if(session()->has('message_medecin'))
                            <div class="alert alert-success mt-2">
                                {{ session('message_medecin') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Centres de diagnostic médical</h5>
                        <p class="card-text">Gérez les centres de diagnostic médical affiliés à votre cabinet.</p>
                        <a href="{{ route('center') }}" class="btn btn-primary"><i class="fas fa-clinic-medical"></i> Accéder</a>
                        @if(session()->has('message_center'))
                            <div class="alert alert-success mt-2">
                                {{ session('message_center') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Laboratoires d'analyse</h5>
                        <p class="card-text">Gérez les laboratoires d'analyse associés à votre cabinet.</p>
                        <a href="{{ route('laboratoir') }}" class="btn btn-primary"><i class="fas fa-flask"></i> Accéder</a>
                        @if(session()->has('message_laboratoir'))
                            <div class="alert alert-success mt-2">
                                {{ session('message_laboratoir') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>




</main>



<footer class="bg-light py-3 mt-auto">
        <div class="container">
            <p>&copy; Cabinet médical - 2024</p>
        </div>
    </footer>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
