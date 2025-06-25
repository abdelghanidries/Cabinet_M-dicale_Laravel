<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des radiologues</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Custom CSS */
        .biologist-icon {
            width: 24px;
            height: 24px;
            margin-right: 5px;
        }
        .modal-dialog {
            max-width: 80%;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <div class="col">
            <h3 class="mb-4"><i class="fa-solid fa-list"></i> Liste des radiologues </h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>Full Name</th>
                          
                            <th>Email</th>
                          
                            
                            <th>Address</th>
                            <th>radiologue photo</th>
                        </tr>
                    </thead>


                    <tbody>

                        @foreach($medicaldiagnosticimagingcenter as $center)
                        
                        <tr>
                            <td>{{ $center->name }} {{ $center->surname }}</td>
                            <td>{{ $center->email }}</td>
                            <td>{{ $center->adress }}</td>
                            <td>
                                <button type="button" class="btn btn-primary view-image-btn" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="/storage/{{ $center->center_picture }}">
                                    View Image
                                </button>
                            </td>



                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>

<!-- Modal pour afficher l'image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">radiologe photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="" id="modalImage" class="img-fluid" alt="Doctor's Picture">
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- Font Awesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>

</body>
</html>
