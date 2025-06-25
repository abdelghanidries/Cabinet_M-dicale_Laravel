<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Analyses Médicales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #success-alert {
            position: relative;
            padding-right: 50px;
        }
        #progress-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background-color: green;
            transition: width 15s linear;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        .table tbody tr:hover {
            background-color: #f1f1f1;
        }
        .table thead th:last-child, .table tbody td:last-child {
            text-align: center;
        }
        .modal-body img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body>
    @if(session('valider'))
    <div id="success-alert" class="alert alert-success">
        {{ session('valider') }}
        <div id="progress-bar" class="progress-bar"></div>
    </div>
    @endif

    <div class="container my-5">
        <div class="text-center mb-4">
            <h2>Liste des radios validées</h2>
            <h3>Nombre de demandes validées: {{$countNotOui}}</h3>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>ID Radio</th>
                        <th>ID Doctor</th>
                        <th>Nom Doctor</th>
                        <th>ID Patient</th>
                        <th>Nom du Patient</th>
                        <th>IRM (Imagerie par Résonance Magnétique)</th>
                        <th>Tomodensitométrie (scanner CT ou TDM)</th>
                        <th>Échographie (Ultrasons)</th>
                        <th>Médecine nucléaire</th>
                        <th>Radiologie interventionnelle</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($radioSansOui as $radio)
                    <tr>
                        <td>{{ $radio->id }}</td>
                        <td>{{ $radio->iddoctor }}</td>
                        <td>{{ $radio->nomdoctor }}</td>
                        <td>{{ $radio->idpatient }}</td>
                        <td>{{ $radio->nompatient }}</td>

                        <td>
                            @if($radio->IRM === 'non')
                                {{ $radio->IRM }}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}IRM">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <div class="modal fade" id="imageModal{{ $radio->id }}IRM" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}IRM" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}IRM">Image IRM</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'.$radio->IRM) }}" class="img-fluid" alt="Image IRM">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>

                        <td>
                            @if($radio->Tomodensitométrie === 'non')
                                {{ $radio->Tomodensitométrie }}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}CT">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <div class="modal fade" id="imageModal{{ $radio->id }}CT" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}CT" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}CT">Image Tomodensitométrie</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'.$radio->Tomodensitométrie) }}" class="img-fluid" alt="Image Tomodensitométrie">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>

                        <td>
                            @if($radio->Échographie === 'non')
                                {{ $radio->Échographie }}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}Echo">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <div class="modal fade" id="imageModal{{ $radio->id }}Echo" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}Echo" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}Echo">Image Échographie</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'.$radio->Échographie) }}" class="img-fluid" alt="Image Échographie">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>

                        <td>
                            @if($radio->Médecine_nucléaire === 'non')
                                {{ $radio->Médecine_nucléaire }}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}Nuc">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <div class="modal fade" id="imageModal{{ $radio->id }}Nuc" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}Nuc" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}Nuc">Image Médecine Nucléaire</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'.$radio->Médecine_nucléaire) }}" class="img-fluid" alt="Image Médecine Nucléaire">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>

                        <td>
                            @if($radio->Radiologie_interventionnelle === 'non')
                                {{ $radio->Radiologie_interventionnelle }}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}Inter">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <div class="modal fade" id="imageModal{{ $radio->id }}Inter" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}Inter" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}Inter">Image Radiologie Interventionnelle</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'.$radio->Radiologie_interventionnelle) }}" class="img-fluid" alt="Image Radiologie Interventionnelle">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var alert = document.getElementById('success-alert');
            var progressBar = document.getElementById('progress-bar');

            setTimeout(function() {
                progressBar.style.width = '0%';
            }, 100);

            setTimeout(function() {
                alert.style.display = 'none';
            }, 15000);
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
