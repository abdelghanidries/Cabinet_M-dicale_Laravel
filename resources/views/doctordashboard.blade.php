<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doc Dashboard</title>
    <link rel="stylesheet" href="{{asset('css/docdashboard.css')}}">


</head>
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
          <div class="title">
          @if(Auth::guard('doctor')->check())
			<h1>{{Auth::user()->name}}</h1>
			<h1>{{Auth::user()->email}}</h1>
            <form class="deconnexion" method="post" action="{{Route('logout')}}">
		{{csrf_field()}}

			<button type="submit">Deconnexion</button>
			
		</form>
            
            @else
            <a href="connexion">connexion</a>
            <a href="inscription">inscription</a>
            
            
            @endif    
        </div>
  
</header>
<body>
    <div class="dash">
            <ul >
        <li>
        <a href="">
        <img class="pfp" src="" alt="">
        <h3>hamid</h3>
        </a>
        </li>
        <li>
        <a href="">RDV</a>
        </li>    
        <li>
        <a href="">patients</a>
        </li>
        <li></li>
        <li></li>

    </ul>
    </div>

</body> -->
