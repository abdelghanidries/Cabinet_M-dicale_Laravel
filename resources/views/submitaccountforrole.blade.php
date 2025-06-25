<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateur Role</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="{{ asset('css/sb.css') }}"> -->
    <style>

.navbar{

    background-color: #007bff;

}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">
      <svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="appname" style="color:#c2d2eb;"> DOCTOR'S </span> <span class="appname" style="color: #fffefe;"> OFFICE </span>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item active">
          <a class="nav-link" href="{{ route('home') }}">Accueil <span class="sr-only">(current)</span></a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    <main class="container">
        <div class="we text-center mb-4">
            <h1>Utilisateur Role</h1>
        </div>

        <section class="na">
            @if(Auth::check())
            <div class="card mb-4">
                <div class="card-header">
                    <input type="checkbox" id="doctor" name="role" value="Doctor">
                    <label for="doctor">Médecin</label>
                </div>
                <div class="card-body" id="doctorinformations">
                    <form action="{{Route('submitReview')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="role" value="Doctor">
                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{Auth::user()->name}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="surname">Prénom</label>
                            <input type="text" class="form-control" id="surname" name="surname" value="{{Auth::user()->surname}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="date">Date de naissance</label>
                            <input type="date" class="form-control" id="date" name="dateofbirth" value="{{Auth::user()->birthday}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{Auth::user()->email}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="speciality">Spécialité</label>
                            <input type="text" class="form-control" id="speciality" name="speciality">
                        </div>
                        <div class="form-group">
                            <label for="adress1">Adresse</label>
                            <input type="text" class="form-control" id="adress1" name="adress">
                        </div>
                        <div class="form-group">
                            <label for="adressproof1">adresse pro</label>
                            <input type="file" class="form-control-file" id="adressproof1" name="adressproofpic">
                        </div>
                        <div class="form-group">
                            <label for="license1">License Pro</label>
                            <input type="file" class="form-control-file" id="license1" name="licensepic">
                        </div>
                        <div class="form-group">
                            <label for="pfp1">Image de profil</label>
                            <input type="file" class="form-control-file" id="pfp1" name="docorcenterpic">
                        </div>
                        <button type="submit" class="btn btn-primary">Soumettre</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <input type="checkbox" id="medicaldiagnosticimagingmanager" name="role" value="Medical Diagnostic Imaging Manager">
                    <label for="medicaldiagnosticimagingmanager">Centre d'imagerie</label>
                </div>
                <div class="card-body" id="medicaldiagnosticimagingcenterinfo">
                    <form action="{{Route('submitReview')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="role" value="Medical Diagnostic Imaging Manager">
                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{Auth::user()->name}}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="surname">Prénom</label>
                            <input type="text" class="form-control" id="surname" name="surname" value="{{Auth::user()->surname}}" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="date">Date de naissance</label>
                            <input type="date" class="form-control" id="date" name="dateofbirth" value="{{Auth::user()->birthday}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{Auth::user()->email}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="adress2">Adresse</label>
                            <input type="text" class="form-control" id="adress2" name="adress">
                        </div>
                        <div class="form-group">
                            <label for="adressproof2">Preuve d'adresse</label>
                            <input type="file" class="form-control-file" id="adressproof2" name="adressproofpic">
                        </div>
                        <div class="form-group">
                            <label for="license2">License Pro</label>
                            <input type="file" class="form-control-file" id="license2" name="licensepic">
                        </div>
                        <div class="form-group">
                            <label for="pfp2">Image</label>
                            <input type="file" class="form-control-file" id="pfp2" name="docorcenterpic">
                        </div>
                        <button type="submit" class="btn btn-primary">Soumettre</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <input type="checkbox" id="medicalanlysislaboratorymanager" name="role" value="Medical Anlysis Laboratory Manager">
                    <label for="medicalanlysislaboratorymanager">Laboratoire d'analyse</label>
                </div>
                <div class="card-body" id="medicalanlysislaboratoryinfo">
                    <form action="{{Route('submitReview')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="role" value="Medical Anlysis Laboratory Manager">
                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{Auth::user()->name}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="surname">Prénom</label>
                            <input type="text" class="form-control" id="surname" name="surname" value="{{Auth::user()->surname}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="date">Date de naissance</label>
                            <input type="date" class="form-control" id="date" name="dateofbirth" value="{{Auth::user()->birthday}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{Auth::user()->email}}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="adress3">Adresse</label>
                            <input type="text" class="form-control" id="adress3" name="adress">
                        </div>
                        <div class="form-group">
                            <label for="adressproof3">Preuve d'adresse</label>
                            <input type="file" class="form-control-file" id="adressproof3" name="adressproofpic">
                        </div>
                        <div class="form-group">
                            <label for="license3">License Pro</label>
                            <input type="file" class="form-control-file" id="license3" name="licensepic">
                        </div>
                        <div class="form-group">
                            <label for="pfp3">Image</label>
                            <input type="file" class="form-control-file" id="pfp3" name="docorcenterpic">
                        </div>
                        <button type="submit" class="btn btn-primary">Soumettre</button>
                    </form>
                </div>
            </div>
            @endif
        </section>
    </main>

    <style>
        #doctorinformations, #medicaldiagnosticimagingcenterinfo, #medicalanlysislaboratoryinfo {
            display: none;
        }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="{{asset('js/showhide.js')}}"></script>
</body>
</html>
