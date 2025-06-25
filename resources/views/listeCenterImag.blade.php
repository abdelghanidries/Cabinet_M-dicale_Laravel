<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Centre d'imagerie médicale</title>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .table-image td {
            vertical-align: middle;
        }

        .table-image td img {
            max-width: 150px;
            display: block;
            margin: 0 auto;
        }

        .table-image .btn {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }

        .modal-dialog-centered {
            min-height: calc(100% - 1rem);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            width: 100%;
            max-width: 1000px;
        }

        .modal-body img {
            max-width: 100%;
            height: 800px;
        }

        /* Sidebar styles */
        .sidebar {
            height: 100%;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a50;
            padding-top: 60px; /* Adjust according to navbar height */
            z-index: 1;
        }

        .sidebar a {
            padding: 15px 15px;
            margin-left:20px;
            text-decoration: none;
            font-size: 17px;
            color: white;
            display: block;
        }

        .sidebar a:hover {
            background-color: #e9ecef;
        }
      
        /* Adjust main content area */
        .content {
            margin-left: 250px; 
            padding-top: 20px;
        }
    </style>
</head>
<body>
<!-- Sidebar -->
<div class="sidebar">
    <a href="{{ route('home') }}">Accueil</a>
    <a href="#">Ajouter</a>
</div>

<!-- Page content -->
<div class="content">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="logo"> 
            <a href=""><svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5" stroke="#E13030" stroke-linecap="round" stroke-linejoin="round"/>
            </svg></a>
            <a href="">
                <span class="appname" style="color:#c2d2eb;">  DOCTOR'S  </span> <span class="appname" style="color: #fffefe;"> OFFICE </span>
            </a>
        </div>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="{{route('home')}}">Accueil <span class="sr-only">(current)</span></a>
                </li>
            </ul>
        </div>
    </nav>


    <div class="container mt-5">
        <h2 class="text-center mb-4"><i class="fa-solid fa-list"></i> Liste des images médicales <i class="fas fa-x-ray"></i> </h2>
        <a class="nav-link" href=" {{route('imagerier')}} ">Ajouter <i class="fa-solid fa-plus"></i></a>
        <div class="table-responsive">
        
            <table class="table table-striped table-image">
                <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Image</th>
                    <th>patient</th>
                    <th>Description</th>
                    <th>supprimer</th>
                    <th>Télécharger</th>
                </tr>
                </thead>
                <tbody>
                @foreach($images as $image)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <button type="button" class="btn btn-link view-image" data-toggle="modal" data-target="#imageModal{{ $loop->iteration }}"><i class="fa-solid fa-image"></i> Voir Image</button>
                        </td>
                        
                     
                        <td>{{ optional($image->patient)->prenom }}</td>

                        <td>{{ $image->description }}</td>

                        <td>
                            <form action="{{ route('delete_image', ['id' => $image->id]) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"> <i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        <td>
       <a href="{{ asset('images/' . $image->image) }}" download="{{ $image->patient->nom }}.{{ pathinfo($image->image, PATHINFO_EXTENSION) }}" class="btn btn-primary">
          <i class="fa-solid fa-download"></i> Télécharger
        </a>
      </td>

                    </tr>

                    <!-- Modal -->
                    <div class="modal fade" id="imageModal{{ $loop->iteration }}" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="imageModalLabel">Image médicale</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="{{ asset('images/' . $image->image) }}" class="img-fluid" alt="Image médicale">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif 
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
