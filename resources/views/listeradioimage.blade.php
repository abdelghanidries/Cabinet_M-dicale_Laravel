<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Analyses Médicales</title>
    <!-- Inclure les fichiers CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2>Liste des radio</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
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
                        <th>Ajouter un radio</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($listeradion as $radio)
                    <tr>
                        <td>{{ $radio->id }} </td>
                        <td>{{ $radio->iddoctor }}</td>
                        <td>{{ $radio->nomdoctor }}</td>
                        <td>{{ $radio->idpatient }}</td>
                        <td>{{ $radio->nompatient }}</td>
                        <td>
                            @if($radio->IRM === 'non')
                                {{ $radio->IRM }}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <!-- Modal pour afficher l'image en taille réelle -->
                                <div class="modal fade" id="imageModal{{ $radio->id }}" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}">Image Médicale</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'.$radio->IRM) }}" class="img-fluid" alt="Image Médicale">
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
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <!-- Modal pour afficher l'image en taille réelle -->
                                <div class="modal fade" id="imageModal{{ $radio->id }}" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}">Image Médicale</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'.$radio->Tomodensitométrie) }}" class="img-fluid" alt="Image Médicale">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td>
                            @if( $radio->Échographie === 'non')
                                {{  $radio->Échographie}}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <!-- Modal pour afficher l'image en taille réelle -->
                                <div class="modal fade" id="imageModal{{ $radio->id }}" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}">Image Médicale</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'. $radio->Échographie) }}" class="img-fluid" alt="Image Médicale">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>


                        <td>
                            @if( $radio->Médecine_nucléaire === 'non')
                                {{  $radio->Médecine_nucléaire}}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <!-- Modal pour afficher l'image en taille réelle -->
                                <div class="modal fade" id="imageModal{{ $radio->id }}" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}">Image Médicale</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'. $radio->Médecine_nucléaire) }}" class="img-fluid" alt="Image Médicale">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>

                        <td>
                            @if(  $radio->Radiologie_interventionnelle === 'non')
                                {{   $radio->Radiologie_interventionnelle}}
                            @else
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $radio->id }}">
                                    <i class="fas fa-image"></i> Voir l'image
                                </a>

                                <!-- Modal pour afficher l'image en taille réelle -->
                                <div class="modal fade" id="imageModal{{ $radio->id }}" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel{{ $radio->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}">Image Médicale</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('images/'. $radio->Radiologie_interventionnelle) }}" class="img-fluid" alt="Image Médicale">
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

    <!-- Inclure le script JavaScript de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
