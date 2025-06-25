

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil Cabinet médical</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{asset('css/home.css')}}">
  <style>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    .search-bar {
    margin-top: 10px;
}

.search-bar form {
    display: flex;
    align-items: center;
}

.search-bar input[type="text"] {
    padding: 5px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 4px;
    margin-right: 5px;
}

.search-bar button {
    padding: 5px 10px;
    font-size: 14px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.search-bar button:hover {
    background-color: #0056b3;
}


    .client-patient-pic {
      width: 100%; 
      display: block; 
    }

    .image-container {
      position: relative;
    }

    .text-onimage {
      position: absolute;
      top: 50%;
      left: 20%;
      transform: translate(-50%, -50%);
      color: black;
      text-align: left;
      padding: 10px;
      width: 40%;
      max-width: 500px; 
    }

    .text-onimage h1,
    .text-onimage p,
    .text-onimage a {
      margin: 5px;
    }

    .text-onimage h1 {
      font-size: 2rem;
    }

    .text-onimage p {
      font-size: 1.2rem;
    }

    .text-onimage a {
      display: inline-block;
      padding: 10px 20px;
      background-color: #E13030;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }

    @media (max-width: 768px) {
      .text-onimage h1 {
        font-size: 1.5rem; 
      }

      .text-onimage p {
        font-size: 1rem;
      }

      .text-onimage a {
        padding: 8px 16px;
      }
    }

    @media (max-width: 480px) {
      .text-onimage {
        width: 90%; 
        padding: 10px;
      }

      .text-onimage h1 {
        font-size: 1.2rem; 
      }

      .text-onimage p {
        font-size: 0.9rem;
      }

      .text-onimage a {
        padding: 5px 12px;
      }
    }

    @keyframes pulse {
      0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(0, 0, 0, 0.7);
      }
      70% {
        transform: scale(1);
        box-shadow: 0 0 0 10px rgba(0, 0, 0, 0);
      }
      100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(0, 0, 0, 0);
      }
    }

    .pulse-container {
      position: fixed;
      bottom: 20px;
      left: 0;
      width: 100%;
      display: flex;
      justify-content: center;
    }

    .pulse-icon {
      animation: pulse 1.5s infinite;
      background-color: rgba(0, 255, 0, 0.2); 
      border-radius: 50%; 
      padding: 20px; 
    }

    .pulse-icon path {
      stroke: blue;
    }

    .card:hover {
      box-shadow: 0 0 10px rgba(0, 0, 255, 0.5);
    }

    header {
      background-color: #343a50;
      color: white;
      padding: 10px 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header .logo a {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: white;
    }

    header .logo a svg {
      margin-right: 10px;
    }

    header nav ul {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    header nav ul li {
      margin: 0 10px;
    }

    header nav ul li a {
      text-decoration: none;
      color: white;
    }

    header .title {
      display: flex;
      align-items: center;
    }

    header .title a,
    header .title form button {
      text-decoration: none;
      color: white;
      margin-left: 10px;
      background: none;
      border: none;
    }

    header .cv .hello a,
    header .cv .hi a {
      color: white;
      text-decoration: none;
      margin-right: 10px;
    }

    @media (max-width: 768px) {
      header {
        flex-direction: column;
        align-items: flex-start;
        padding: 10px;
      }

      header .logo,
      header nav ul,
      header .title {
        margin-bottom: 10px;
      }

      header nav ul {
        flex-direction: column;
      }

      header nav ul li {
        margin: 5px 0;
      }
    }

    @media (max-width: 480px) {
      .services .card {
        margin-bottom: 20px;
      }

      footer {
        text-align: center;
      }

      footer .container {
        padding: 10px;
      }

      footer .row {
        flex-direction: column;
      }

      footer .col-md-3 {
        margin-bottom: 20px;
      }
    }
  </style>
  </style>
</head>
<body>
   
<header>
          <div class="logo"> 
            <a href=""><svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="">
            <span class="appname" style="color:#c2d2eb;"> DOCTOR'S </span> <span class="appname" style="color: #fffefe;"> OFFICE </span>
            </a>
        </div>
        <span class="clock" id="clock"></span>
      
          <nav >
          
              <ul>
              <li><a href="#carte">Nos services</a></li>
              <li><a href="#medecin">Nos médecins</a></li>
              @auth
             <li><a href="/prender_rdv/{{Auth()->user()->id}}"><i class="fa-sharp fa-regular fa-timer"></i>   Prendre rendez-vous</a></li>
             @endauth

              <li><a href="#footer">Contactez-nous</a></li>
            </ul>
          </nav>

          <div class="title">
            @if(Auth()->check())
            <a href="{{Route('profilepage')}}"><i class="fa-solid fa-user"></i>  {{Auth::user()->name}}</a>
            <form class="deconnexion" method="post" action="{{Route('logout')}}">
				    {{csrf_field()}}
              
				    <button type="submit"><i class="fa-sharp fa-solid fa-arrow-left-from-bracket"></i> Deconnexion</button>
			          
			      </form>
            <div class="search-bar">
            <form action="/search" method="GET">
                <input type="text" name="speciality" placeholder="Rechercher par spécialité...">
                <!-- <button type="submit">Rechercher</button> -->
            </form>
        </div>
         </div>
            @else
          <div class="cv">  
            <div class="hello">
            <a href="connexion">se connectre</a>
           </div>
           <div class="hi">
            <a href="inscription">S'inscrire</a>
          </div>
            @endif    
            </div>  
   
      </header>


<main>
<section class="image-text-cont">
  <div class="">
   
    <div class="image-container">
      <img class="client-patient-pic full-width-image" src="{{asset('img/patientclient.jpg')}}" alt="">
      <div class="text-onimage">
        <h1>Bienvenue chez nous</h1>
        <p>Notre cabinet médical est à votre service pour répondre à tous vos besoins de santé. Nos médecins sont expérimentés et attentionnés, et nous offrons des soins de qualité pour tous nos patients.</p>
        <a href="#" class="btn btn-primary">Prendre rendez-vous</a>
      </div>
    </div>
  </div>
</section>





  <section class="services bg-light" id="carte">
    <div class="container">
      <h1 class="text-center mt-5">Services Médicaux</h1>
      <div class="row mt-5">
        <div class="col-md-4">
          <div class="card service-card">
            <div class="card-body">
              <i class="fas fa-user-md"></i>
              <h5 class="card-title">Consultations Médicales</h5>
              <p class="card-text">Réservez une consultation avec nos médecins spécialisés.</p>
              <a href="#" class="btn btn-primary">En savoir plus</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card service-card">
            <div class="card-body">
              <i class="fas fa-briefcase-medical"></i>
              <h5 class="card-title">Examens Médicaux</h5>
              <p class="card-text">Effectuez des examens pour évaluer votre santé.</p>
              <a href="#" class="btn btn-primary">En savoir plus</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card service-card">
            <div class="card-body">
              <i class="fas fa-pills"></i>
              <h5 class="card-title">Pharmacie</h5>
              <p class="card-text">Obtenez vos médicaments et produits pharmaceutiques.</p>
              <a href="#" class="btn btn-primary">En savoir plus</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>




  <section class="doctors"id="medecin">
    <div class="container">
      <h3 class="text-center mt-5">Nos médecins</h3>
      <ul class="list-unstyled d-flex flex-wrap justify-content-center">
        @foreach ($doctors as $doctor)
        <li class="text-center m-4">
        <!-- <img src="{{ asset('storage/images/' . $doctor->docpic) }}" alt="Doctor" class="img-fluid rounded-circle"> -->
        @auth
            <a href="{{route('calen')}}">Prendre rendez-vous chez</a>
        @endauth
          <h4 class="mt-3">Dr. {{ $doctor->name}}</h4>


          <p>specialite: {{$doctor->speciality}}</p>
        
        </li>
        @endforeach
      </ul>
    </div>
  </section>

  <footer class="bg-dark text-white"id="footer">
    <div class="container py-5">
      <div class="row">
        <div class="col-md-3">
          <h3>Cabinet Médical Doctor's Office</h3>
          <p>123 Rue du Docteur<br>75000 bejaia, algerie</p>
        </div>
        <div class="col-md-3">
          <h3>Horaires d'ouverture</h3>
          <ul class="list-unstyled">
            <li>dimanche  - jeudi : 9h - 16:00h</li>
            <li>samedi,vendredi : Fermé</li>
          </ul>
        </div>
        <div class="col-md-3">
          <h3>Services</h3>
          <ul class="list-unstyled">
            <li>Consultations médicales</li>
            <li>Examens de santé</li>
            <li>centre d'analyse</li>
            <li>centre d'imagerier</li>
            <li>Vaccinations</li>
          </ul>
        </div>
        <div class="col-md-3">
        <h3>Contact</h3>
        <p>Téléphone : +213 05 40 13 85 03<br>Email : contact@gmail.com</p>
        <p>Suivez-nous sur :</p>
        <ul class="list-inline">
          <li class="list-inline-item"><a href="#"><i class="fa fa-facebook"></i></a></li>
          <li class="list-inline-item"><a href="#"><i class="fa fa-twitter"></i></a></li>
          <li class="list-inline-item"><a href="#"><i class="fa fa-instagram"></i></a></li>
        </ul>
      </div>
      </div>
    </div>
  </footer>
 
</main>
<!-- <svg class="pulse-icon" width="1916" height="129" viewBox="0 0 1916 129" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M0 75H312L319 44L328 95L343 1L363 128L377 44L382 95L387 75H1916" stroke="#DEDEDE" stroke-width="3"/>
</svg> -->
<script>
  function updateClock() {
    const now = new Date();
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');
    document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
  }
  setInterval(updateClock, 1000);
  updateClock(); 
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
