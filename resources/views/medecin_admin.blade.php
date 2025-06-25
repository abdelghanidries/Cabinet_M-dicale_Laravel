<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        /* Custom CSS for alignment */
        .icon-btn {
            display: inline-flex;
            align-items: center;
        }
        .icon-btn i {
            margin-right: 5px;
        }
        table thead {

            background-color: #f3f4f6;
        }
        table thead th {
            /* Bleu pour les titres de tableau */
            color: green; /* Texte blanc pour une meilleure lisibilité */
        }
        .container {
            margin-top: 50px;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .table td, .table th {
            padding: 12px; /* Ajustement de l'espacement interne */
            font-size: 14px; /* Taille de police légèrement réduite */
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f3f4f6; /* Couleur de fond alternative pour une meilleure lisibilité */
        }
        .biologist-icon {
            width: 24px;
            height: 24px;
            margin-right: 5px;
        }
    </style>
</head>
<body>
<div class="container">
        <div class="row">
            <div class="col">
                <h3 class="mb-4"><i class="fa-regular fa-list-dropdown"></i> liste des demande des  médecins <i class="fas fa-user-md biologist-icon"></i></h3>
                <a href="{{route('liste_doc')}}"><h3>voir liste medecins<h3></a><br>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                            <th>Nom</th>
                            <th>Date de naissance</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Spécialité</th>
                            <th>Adresse</th>
                            <th>Adresse pro</th>
                            <th>Licence</th>
                            <th>Photo du médecin</th>
                            <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach($reviewapplicationsfordoctors as $rvapp)
                <tr>
                    <td>{{ $rvapp->name }} {{$rvapp->surname}}</td>
                    <td>{{ $rvapp->dateofbirth }}</td>
                    <td>{{ $rvapp->email }}</td>
                    <td>{{ $rvapp->role }}</td>
                    <td>{{ $rvapp->speciality }}</td>
                    <td>{{ $rvapp->adress }}</td>
                    <td>{{ $rvapp->adressproofpic }}</td>
                    <td>{{ $rvapp->licensepic }}</td>
                    <td>
            <button type="button" class="btn btn-primary view-image-btn" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="/storage/{{ $rvapp->docorcenterpic }}">
                voir_image
            </button>
        </td>
                    <td>
                        <form action="{{ route('seedetailsdoc') }}" method="post">
                            @csrf
                            <input type="hidden" name="name" value="{{ $rvapp->name }} {{$rvapp->surname}}">
                            <input type="hidden" name="dateofbirth" value="{{ $rvapp->dateofbirth }}">
                            <input type="hidden" name="email" value="{{ $rvapp->email }}">
                            <input type="hidden" name="role" value="{{ $rvapp->role }}">
                            <input type="hidden" name="speciality" value="{{ $rvapp->speciality }}">
                            <input type="hidden" name="adress" value="{{ $rvapp->adress }}">
                            <input type="hidden" name="adressproofpic" value="{{ $rvapp->adressproofpic }}">
                            <input type="hidden" name="licensepic" value="{{ $rvapp->licensepic }}">
                            <input type="hidden" name="docorcenterpic" value="{{ $rvapp->docorcenterpic }}">
                            <div class="d-flex">
                                    <button type="submit" class="btn btn-primary me-2">valider</button>
                                    <div class="icon-btn text-primary">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                </div>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
       
    </div>
<!-- Modal pour afficher l'image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="" id="modalImage" class="img-fluid" alt="Image">
            </div>
        </div>
    </div>
</div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>

</body>
</html>
