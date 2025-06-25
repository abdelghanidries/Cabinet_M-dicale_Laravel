<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="connexion.js"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="appname" style="color:#c2d2eb;"> DOCTOR'S </span>
                <span class="appname" style="color: #fffefe;"> OFFICE </span>
            </a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="#">Accueil</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
            @if(session('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
            @endif  
                <header>
                    <h2 class="text-center mt-3">  inscription <i class="fa-sharp fa-solid fa-arrow-right-to-bracket"></i></h2>
                </header>

                <form action="{{Route('after-subscription')}}" method="post" class="mt-5">
                    {{csrf_field()}}
                    <div class="form-group">
                        <label for="prenom">Nom :</label>
                        <input placeholder="Nom" type="text" class="form-control" id="nom" name="nom" required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom :</label>
                        <input placeholder="Prénom" type="text" class="form-control" id="prenom" name="prenom" required>
                    </div>

                    <div class="form-group">
                        <label for="dateNaissance">Date de naissance :</label>
                        <input type="date" class="form-control" id="dateNaissance" name="dateNaissance" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail :</label>
                        <input placeholder="example@example.com" type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Mot de passe :</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                        <span id="passwordLength"></span>
                    </div>

                    <div class="form-group">
                        <label for="passwordConfirm">Confirmer le mot de passe :</label>
                        <input type="password" class="form-control" id="passwordConfirm" name="passwordConfirm" minlength="8" required>
                        <span id="passwordMatch"></span>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Soumettre</button>
                        <button type="reset" class="btn btn-secondary">Réinitialiser</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
