<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page de Profil</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .navbar-custom {
      background-color: #007bff;
    }
    .footer-custom {
      background-color: #007bff;
      color: white;
      padding: 10px 0;
      text-align: center;
      margin-top: 20px;
    }
    .form-container {
      max-width: 500px;
      margin: auto;
      background: #f7f7f7;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .appname {
      font-weight: bold;
    }
    .photo-gallery img {
      width: 100%;
      height: auto;
      border-radius: 8px;
      margin-top: 20px;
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

<main class="container mt-4">
  <section class="form-container">
    <h2 class="text-center mb-4">Page de Profil</h2>
    @if(Auth::check())
      <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" value="{{Auth::user()->name}}" readonly>
      </div>
      <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" value="{{Auth::user()->surname}}" readonly> 
      </div>
      <div class="form-group">
        <label for="date">Date de naissance</label>
        <input class="form-control" type="date" id="date" name="date" value="{{Auth::user()->birthday}}" readonly>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{Auth::user()->email}}" readonly>
      </div>
    @endif
    <div class="d-flex justify-content-between">
      <a href="{{ route('changepassword') }}" class="btn btn-link">Changer mot de passe?</a>
      <a href="{{ route('submitaccountforrole') }}" class="btn btn-link">Choisir un rôle!</a>
    </div>
  </section>
  
 
</main>



<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
