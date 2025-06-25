<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page des rendez_vous</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS -->
    <!--<link rel="stylesheet" href="{{asset('css/rdv.css')}}">-->
    <link rel="icon" type="image/png" href="{{ asset('icon/rendez-vous-en-ligne.png') }}">

</head>
<body>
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
        <img src="{{ asset('icon/rendez-vous-en-ligne.png') }}" width="50px" hight="50px">

            <h3 class="mb-0"><i class="fa-solid fa-timer"></i> Gestion des rendez-vous</h3>
        </div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('doctor.dashboard')}}"><i class="fa-sharp fa-solid fa-house-chimney"></i> Accueil</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title mb-4">Prendre rendez-vous</h1>
                        <form method="post" action="{{Route('prdrdv')}}">
                            @csrf
                            <div class="form-group">
                                <label for="rendez-nom">Nom compte</label>
                                <input id="nom" name="nom" value="{{old('nom')}}" type="text" class="form-control">
                                @error('nom')
                                <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <!-- Ajoutez les autres champs de formulaire de la même manière -->
                            
                            <div class="form-group">
                                <label for="rendez_num">Numéro de téléphone</label>
                                <input id="rendez_num" name="rendez_num" value="{{old('rendez_num')}}" type="text" class="form-control">
                                @error('rendez_num')
                                <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="rendez-motif">Motif de visite</label>
                                <textarea id="motif" name="motif" rows="4" class="form-control">{{old('motif')}}</textarea>
                                @error('motif')
                                <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="rendez-date">Date souhaitée :</label>
                                <input id="date" name="date" value="{{old('date')}}" type="date" class="form-control">
                                @error('rendez-date')
                                <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="rendez-heure">Heure souhaitée :</label>
                                <input id="heure" name="heure" value="{{old('heure')}}" type="time" class="form-control">
                                @error('heure')
                                <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">ajouter <i class="fa-solid fa-plus"></i> </button>
                                <button type="reset" class="btn btn-primary">annuler <i class="fa-solid fa-xmark"></i></button>
                            </div>
                           
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <h3>Liste des rendez-vous :</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Numéro de téléphone</th>
                            <th>Motif</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($rendez_vous) && count($rendez_vous)>0)
                        @foreach ($rendez_vous as $rendez)
                        <tr>
                            <td>{{$rendez['nom']}}</td>
                            <td>{{$rendez['rendez_num']}}</td>
                            <td>{{$rendez['motif']}}</td>
                            <td>{{$rendez['date']}}</td>
                            <td>{{$rendez['heure']}}</td>
                            <td>
                                <form action="{{route('rendez_vous.destroy', $rendez->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit"> <i class="fa-solid fa-trash"></i></button>
                                   
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="6" class="text-center"><strong>La liste est vide</strong></td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <footer class="bg-dark text-white py-3">
        <div class="container text-center">
            <p>Cabinet médical</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
