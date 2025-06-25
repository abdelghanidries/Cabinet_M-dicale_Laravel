<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
 <!-- Bootstrap CSS  -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   
  <style>
        body, html {
            height: 100%;
        }
        .container {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
}
.form-container {
    max-width: 500px; 
    width: 100%; 
}
        .navbar {
            width: 100%;
            background-color: #0000ff; 
        }
        .navbar-brand .appname {
            color: #ffffff; 
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <a class="navbar-brand" href="#">
            <svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="appname"> DOCTOR'S </span>
            <span class="appname"> OFFICE </span>
        </a>
    </nav> 

    <div class="container">
        <div class="form-container">
            <!-- Ajoutez ce bloc avant la balise </form> -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

            <form class="form" action="{{Route('login')}}" method="post">  
                {{csrf_field()}}
                <h1 class="text-center"><i class="fa-solid fa-user"></i> SE CONNECTER</h1>
                <div class="form-group">
                    <input class="form-control" type="email" name="email" id="email" placeholder="Email">
                </div>
                <div class="form-group">
                    <input class="form-control" type="password" name="password" id="password" placeholder="Mot de passe">
                </div>
                <div class="form-group text-right">
                    <a href="#">Mot de passe oublié?</a>
                </div>
                <div class="form-group">
                    <button class="btn btn-primary btn-block" type="submit" name="login" id="login">Connexion</button>
                </div>


                

                @if(session('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
            @endif  
            </form>  
        </div>
    </div>



    <!-- Bootstrap JS (optional) -->
     <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> 
</body>
</html>

