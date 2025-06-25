<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des patients</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container">
      <div class="logo"> 
            <a href=""><svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="">
            <span class="appname" style="color:#c2d2eb;"> DOCTOR'S </span> <span class="appname" style="color: #fffefe;"> OFFICE </span>
            </a>
        </div>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Nos services</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Prendre rendez-vous</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Gestion des patients</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Contactez-nous</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main class="container mt-5">
    <h2>Gestion des patients</h2>
    <form>
      <div class="mb-3">
        <label for="nom" class="form-label">Nom complet :</label>
        <input type="text" class="form-control" id="nom" name="nom" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Adresse e-mail :</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <div class="mb-3">
        <label for="tel" class="form-label">Numéro de téléphone :</label>
        <input type="tel" class="form-control" id="tel" name="tel" required>
      </div>
      <div class="mb-3">
        <label for="naissance" class="form-label">Date de naissance :</label>
        <input type="date" class="form-control" id="naissance" name="naissance" required>
      </div>
      <div class="mb-3">
        <label for="adresse" class="form-label">Adresse :</label>
        <textarea class="form-control" id="adresse" name="adresse" rows="4" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Ajouter un patient</button>
    </form>

    <h3 class="mt-5">Liste des patients :</h3>
    <table class="table">
      <thead>
        <tr>
          <th>Nom complet</th>
          <th>Adresse e-mail</th>
          <th>Numéro de téléphone</th>
          <th>Date de naissance</th>
          <th>Adresse</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Nadjim</td>
          <td>adresse@mail.com</td>
          <td>05 40 13 85 03</td>
          <td>20/02/1999</td>
          <td>aokas,bejaia</td>
          <td>
            <button class="btn btn-secondary">Modifier</button>
            <button class="btn btn-danger">Supprimer</button>
          </td>
        </tr>
        <tr>
          <td>Nadjim</td>
          <td>adresse@mail.com</td>
          <td>05 40 13 85 03</td>
          <td>20/02/1999</td>
          <td>aokas,bejaia</td>
          <td>
            <button class="btn btn-secondary">Modifier</button>
            <button class="btn btn-danger">Supprimer</button>
          </td>
        </tr>
        <!-- Autres patients ici -->
      </tbody>
    </table>
  </main>
  <footer class="text-center mt-5">
    <p>Cabinet médical | babak i3lm ?</p>
  </footer>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
