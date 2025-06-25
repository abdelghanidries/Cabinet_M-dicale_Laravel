<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centre d'imagerie - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment"></script>
    <style>
        .navbar-brand h2 {
            margin: 0;
            color: #fff;
        }

        .navbar-dark .navbar-nav .nav-link {
            color: #c2d2eb;
        }

        .navbar-dark .navbar-nav .nav-link:hover {
            color: #fff;
        }

        .card-single {
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card-single:hover {
            transform: translateY(-10px);
        }

        .card-single h1 {
            margin: 0;
            font-size: 3rem;
        }

        .card-single span {
            font-size: 1.2rem;
            color: #6c757d;
        }

        .main-content {
            padding: 20px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="appname" style="color:#c2d2eb;">DOCTOR'S</span> <span class="appname" style="color: #fffefe;">OFFICE</span>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('home') }}">Accueil <span class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('calculacentreimagerie') }}">Demandes non validées</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('calculdemandecentreimagerie') }}">Demandes validées</a>
                    </li>
                    <li class="nav-item">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Déconnexion') }}</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
            <li class="nav-item">
            @if(Auth()->check())
           <button> <a href="{{Route('profilepage')}}"> <i class="fa-solid fa-circle-user"></i>  {{Auth::user()->name}}</a></button>
            @endif

        </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Bienvenue chez Centre d'imagerie</h2>
                <p>Ici vous pouvez gérer tous vos services.</p>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card card-single bg-light text-center">
                        <div class="card-body">
                            <h1>{{$countOuiOrNon}}</h1>
                            <span>Demandes non validées</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-single bg-light text-center">
                        <div class="card-body">
                            <h1>{{$countNotOui}}</h1>
                            <span>Demandes validées</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-single bg-light text-center">
                        <div class="card-body">
                            <h1>{{$nbrPatients}}</h1>
                            <span>Patients</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <h2 class="text-center">Nombre de Demandes Validées des Radios</h2>
                <p>Total des demandes : {{ $nbrlisteimagerie }}</p>
                <canvas id="radiosChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof moment !== 'undefined') {
                var ctx = document.getElementById('radiosChart').getContext('2d');
                var data = @json($data);

                var labels = data.map(item => moment(item.date).format('YYYY-MM-DD'));
                var counts = data.map(item => item.count);

                var chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Nombre de Demandes Validées',
                            data: counts,
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(0, 120, 255, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            } else {
                console.error('Moment.js n\'est pas chargé.');
            }
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
