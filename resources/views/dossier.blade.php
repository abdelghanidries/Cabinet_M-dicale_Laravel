<!-- resources/views/dossiermedicale.blade.php -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dossier Médical</title>
    <!-- Importation des styles Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <!-- Style personnalisé -->
    <style>
   
       h1{

        margin-left:20px;

        }
    .custom-main-content {
        margin-left: 25px;
        padding: 2rem;
    }
  


    .custom-card {
        background-color: #007bff;
        color: white; 
    }
    .nav-link {
        color: #6cd14d;
    }
   
    

    @media (max-width: 992px) {

        .custom-main-content {
            margin-left: 0;
            padding: 1rem;
        }
    }

    @media (max-width: 576px) {

        .custom-main-content {
            padding: 0.5rem;
        }
    }
</style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary ">
        <div class="logo">
            <a href=""><svg class="logo-med" width="25" height="20" viewBox="0 0 28 30" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M7.5 4.07213H4.25C2.45507 4.07213 1 5.3122 1 6.8419V26.2302C1 27.76 2.45507 29 4.25 29H23.75C25.545 29 27 27.76 27 26.2302V6.8419C27 5.31221 25.545 4.07213 23.75 4.07213H20.5M7.5 4.07213V5.45703C7.5 6.98673 8.95507 8.22679 10.75 8.22679H17.25C19.045 8.22679 20.5 6.98673 20.5 5.45703V4.07213M7.5 4.07213C7.5 2.92487 8.5913 1.99482 9.9375 1.99482H10.6994C10.7323 1.99482 10.7641 1.98574 10.7905 1.96895L11.1909 1.71301C12.8154 0.674669 15.0803 0.780598 16.5617 1.9642C16.5864 1.98387 16.6189 1.99482 16.6525 1.99482H17.7052C19.2488 1.99482 20.5 2.75669 20.5 4.07213M7.5 17.9209H10.3889L12.1945 13.7663L15.625 22.0756L17.7916 17.9209H20.5"
                        stroke="#E13030" stroke-linecap="round" stroke-linejoin="round" />
                </svg></a>
            <a href="">
                <span class="appname" style="color:#c2d2eb;"> DOCTOR'S </span> <span class="appname"
                    style="color: #fffefe;"> OFFICE </span>
            </a>
        </div>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="{{ route('doctor.dashboard') }}">Accueil <span class="sr-only">(current)</span></a>
                </li>
            </ul>
        </div>
    </nav>

    @if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
        <div id="progress-bar" class="progress-bar"></div>
    </div>



@endif

@if(session('valider'))
    <div id="success-alert" class="alert alert-success">
        {{ session('valider') }}
        <div id="progress-bar" class="progress-bar"></div>
    </div>



@endif
<!-- hhhhhhhhhhhhhhhhhhhhhhhhhhhhh -->
<!-- Contenu principal -->


<div class="custom-main-content">
    <div class="container mt-4">

    <div class="container mt-5">
     <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="card-title mb-4">Liste des patients :</h3>
                    <div class="table-responsive overflow-auto mt-4">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Prenom</th>
                                    <th scope="col">Date de naissance</th>
                                    <th scope="col">action</th>
                                   
                                </tr>
                            </thead>
                            <tbody>
                                 @if(isset($patients) && count($patients)>0)
                                    @foreach ($patients as $patient)
                                        <tr>
                                            <td>{{$patient['nom']}}</td>
                                            <td>{{$patient['prenom']}}</td>
                                            <td>{{$patient['date_naissance']}}</td>
                                            <td>
                                            <button class="btn btn-primary btn-sm" onclick="showCard({{ $patient->id }})">dossier médicale</button>

                                            
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="7"><strong>La liste est vide</strong></td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
            
        </div>
        
     <!-- Contenu principal -->
     </div>
     </div>
    </div>
</div>
<!-- ///////////////////////////////// -->
    <!-- Contenu principal -->
    <div class="custom-main-content">
        <div class="container mt-4">
            <h1><i class="fa-solid fa-folder"></i>  dossier médicale de Patient </h1>

            <!-- Affichage des informations de tous les patients dans des cartes Bootstrap -->
            <div class="row row-cols-1 row-cols-md-2 g-4">
                @if (isset($patients) && !empty($patients))

                    @foreach ($patients as $patient)
                        <div class="col">
                        <div id="card{{ $patient->id }}" class="card custom-card" style="display: none;"> <!-- Ajout de la classe personnalisée et masquer la carte par défaut -->                                <div class="card-body">
                                    <h5 class="card-title">information de patient:</h5>
                                    <h5 class="card-title">id Patient : {{ $patient->id }}</h5>
                                    <h5 class="card-title">Nom : {{ $patient->nom }}</h5>
                                    <h5 class="card-title">Prénom : {{ $patient->prenom }}</h5>
                                    <p class="card-text">Date de naissance : {{ $patient->date_naissance }} </p>
                                    <h5 class="card-title">diagnostique :</h5>


                                    <button type="submit"> <a
                                            href="{{ route('analyselabmed', ['id' => $patient->id, 'name' => $patient->nom]) }}">Analyse
                                            de laboratoire médicale</a>
                                        <button type="submit"> <a
                                                href="{{ route('demanderadion', ['id' => $patient->id, 'name' => $patient->nom]) }}">demande
                                                des radio</a>
                                        </button>
                                        </form>
                                        </td>
                                        <ul>
                                            @if (isset($patient->medicalRecords) && !empty($patient->medicalRecords))
                                                @foreach ($patient->medicalRecords as $dossier)
                                                    <li>Description : {{ $dossier->description }}</li>

                                                    <li>Résultats des analyses : {{ $dossier->resultat }}</li>
                                                    <li>

                                                        <!-- Icone d'image pour afficher dans un modal -->
                                                        <a href="#" class="btn btn-primary" data-toggle="modal"
                                                            data-target="#imageModal{{ $dossier->id }}">
                                                            <i class="fas fa-image"></i> Voir l'image
                                                        </a>

                                                        <!-- Modal pour afficher l'image en taille réelle -->
                                                        <div class="modal fade" id="imageModal{{ $dossier->id }}"
                                                            tabindex="-1" role="dialog"
                                                            aria-labelledby="imageModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="imageModalLabel">
                                                                            Image Médicale</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body text-center">
                                                                        <img src="{{ asset('images/' . $dossier->image) }}"
                                                                            class="img-fluid" alt="Image Médicale">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <!-- liste analyse lab medicale -->


                                                    <!-- Ajoutez d'autres données si nécessaire -->
                                                @endforeach
                                            @else
                                                <li>Aucun information médical trouvé pour ce patient.</li>
                                            @endif
                                            <!--voir la liste des analyse d'un patient-->
                                            @if ($listeanalpat->where('idpatient', $patient->id)->isNotEmpty())
                                                <li>
                                                    <!-- Icone d'image pour afficher dans un modal -->
                                                    <a href="#" class="btn btn-primary" data-toggle="modal"
                                                        data-target="#listeAnalyseModal{{ $patient->id }}">
                                                        <i class="fas fa-image"></i> Voir la liste des analyses
                                                    </a>

                                                    <!-- Modal pour afficher la liste des analyses en taille réelle -->
                                                    <div class="modal fade" id="listeAnalyseModal{{ $patient->id }}"
                                                        tabindex="-1" role="dialog"
                                                        aria-labelledby="listeAnalyseModalLabel{{ $patient->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="listeAnalyseModalLabel{{ $patient->id }}">
                                                                        Liste des Analyses Médicales</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body text-center">
                                                                    <!-- Tableau pour afficher la liste des analyses -->
                                                                    <div class="container">
                                                                        <h2>Liste des Analyses Médicales</h2>
                                                                        <div class="table-responsive">
                                                                            <table class="table table-striped">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>ID analyse</th>
                                                                                        <th>ID Doctor</th>
                                                                                        <th>Nom Doctor</th>
                                                                                        <th>ID Patient</th>
                                                                                        <th>Nom du Patient</th>
                                                                                        <th>Globules Rouges</th>
                                                                                        <th>Teneur en Hémoglobine</th>
                                                                                        <th>Hématocrite</th>
                                                                                        <th>Globules Blancs</th>
                                                                                        <th>Formule Leucocytaire</th>
                                                                                        <th>Plaquettes</th>

                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @foreach ($listeanalpat->where('idpatient', $patient->id) as $lap)
                                                                                        <tr>
                                                                                            <td>{{ $lap->id }}
                                                                                            </td>
                                                                                            <td>{{ $lap->iddoctor }}
                                                                                            </td>
                                                                                            <td>{{ $lap->nomdoctor }}
                                                                                            </td>
                                                                                            <td>{{ $lap->idpatient }}
                                                                                            </td>
                                                                                            <td>{{ $lap->nompatient }}
                                                                                            </td>
                                                                                            <td>{{ $lap->globules_rouges }}
                                                                                            </td>
                                                                                            <td>{{ $lap->teneur_hemoglobine }}
                                                                                            </td>
                                                                                            <td>{{ $lap->hematocrite }}
                                                                                            </td>
                                                                                            <td>{{ $lap->globules_blancs }}
                                                                                            </td>
                                                                                            <td>{{ $lap->formule_leucocytaire }}
                                                                                            </td>
                                                                                            <td>{{ $lap->plaquettes }}
                                                                                            </td>


                                                                                        </tr>
                                                                                    @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endif


                                            <!-- liste des radios d'un patient-->

                                            @if ($radioSansOui->where('idpatient', $patient->id)->isNotEmpty())


                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('radiopatient', ['id' => $patient->id])}}"><i class="fas fa-users"></i> afficher la liste des radios d'un patient</a>
                                            </li>
                                                <li>
                                                    <!-- Icone d'image pour afficher dans un modal -->
                                                    <a href="#" class="btn btn-primary" data-toggle="modal"
                                                        data-target="#listeradioModal{{ $patient->id }}">
                                                        <i class="fas fa-image"></i> Voir la liste des radios d'un
                                                        patient
                                                    </a>

                                                    <!-- Modal pour afficher la liste des radios en taille réelle -->
                                                    <div class="modal fade" id="listeradioModal{{ $patient->id }}"
                                                        tabindex="-1" role="dialog"
                                                        aria-labelledby="listeradioModal{{ $patient->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="listeradioModal{{ $patient->id }}">
                                                                        Liste des radios</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body text-center">
                                                                    <!-- Tableau pour afficher la liste des des radios -->
                                                                    <div class="container">
                                                                        <h2>Liste des radio valideer</h2>
                                                                        <h2>nombre de demande valider:

                                                                        <div class="table-responsive">
                                                                            <table class="table table-striped">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>ID Radio</th>
                                                                                        <th>ID Doctor</th>
                                                                                        <th>Nom Doctor</th>
                                                                                        <th>ID Patient</th>
                                                                                        <th>Nom du Patient</th>
                                                                                        <th>IRM (Imagerie par Résonance
                                                                                            Magnétique)</th>
                                                                                        <th>Tomodensitométrie (scanner
                                                                                            CT ou TDM)</th>
                                                                                        <th>Échographie (Ultrasons)</th>
                                                                                        <th>Médecine nucléaire</th>
                                                                                        <th>Radiologie interventionnelle


                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @foreach ($radioSansOui->where('idpatient', $patient->id)  as $radio)
                                                                                        <tr>
                                                                                            <td>{{ $radio->id }}
                                                                                            </td>
                                                                                            <td>{{ $radio->iddoctor }}
                                                                                            </td>
                                                                                            <td>{{ $radio->nomdoctor }}
                                                                                            </td>
                                                                                            <td>{{ $radio->idpatient }}
                                                                                            </td>
                                                                                            <td>{{ $radio->nompatient }}
                                                                                            </td>
                                                                                            <td>
                                                                                                @if ($radio->IRM === 'non')
                                                                                                {{ $radio->IRM }}
                                                                                            @else
                                                                                                <a href="#"
                                                                                                    class="btn btn-primary"
                                                                                                    data-bs-toggle="modal"
                                                                                                    data-bs-target="#imageModal{{ $radio->id }}">
                                                                                                    <i class="fas fa-image"></i> Voir l'image
                                                                                                </a>

                                                                                                <!-- Modal pour afficher l'image en taille réelle -->
                                                                                                <div class="modal fade"
                                                                                                    id="imageModal{{ $radio->id }}"
                                                                                                    tabindex="-1"
                                                                                                    role="dialog"
                                                                                                    aria-labelledby="imageModalLabel{{ $radio->id }}"
                                                                                                    aria-hidden="true">
                                                                                                    <div class="modal-dialog modal-lg" role="document">
                                                                                                        <div class="modal-content">
                                                                                                            <div class="modal-header">
                                                                                                                <h5 class="modal-title" id="imageModalLabel{{ $radio->id }}">
                                                                                                                    Image Médicale
                                                                                                                </h5>
                                                                                                                <button type="button"
                                                                                                                    class="btn-close"
                                                                                                                    data-bs-dismiss="modal"
                                                                                                                    aria-label="Close"></button>
                                                                                                            </div>
                                                                                                            <div class="modal-body text-center">
                                                                                                                <img src="{{ asset('images/'.$radio->IRM) }}"
                                                                                                                    class="img-fluid"
                                                                                                                    alt="Image Médicale">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            @endif
                                                                                            </td>

                                                                                            <td>
                                                                                                @if ($radio->Tomodensitométrie === 'non')
                                                                                                    {{ $radio->Tomodensitométrie }}
                                                                                                @else
                                                                                                    <a href="#"
                                                                                                        class="btn btn-primary"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#imageModal{{ $radio->id }}">
                                                                                                        <i
                                                                                                            class="fas fa-image"></i>
                                                                                                        Voir l'image
                                                                                                    </a>

                                                                                                    <!-- Modal pour afficher l'image en taille réelle -->
                                                                                                    <div class="modal fade"
                                                                                                        id="imageModal{{ $radio->id }}"
                                                                                                        tabindex="-1"
                                                                                                        role="dialog"
                                                                                                        aria-labelledby="imageModalLabel{{ $radio->id }}"
                                                                                                        aria-hidden="true">
                                                                                                        <div class="modal-dialog modal-lg"
                                                                                                            role="document">
                                                                                                            <div
                                                                                                                class="modal-content">
                                                                                                                <div
                                                                                                                    class="modal-header">
                                                                                                                    <h5 class="modal-title"
                                                                                                                        id="imageModalLabel{{ $radio->id }}">
                                                                                                                        Image
                                                                                                                        Médicale
                                                                                                                    </h5>
                                                                                                                    <button
                                                                                                                        type="button"
                                                                                                                        class="btn-close"
                                                                                                                        data-bs-dismiss="modal"
                                                                                                                        aria-label="Close"></button>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="modal-body text-center">
                                                                                                                    <img src="{{ asset('images/' . $radio->Tomodensitométrie) }}"
                                                                                                                        class="img-fluid"
                                                                                                                        alt="Image Médicale">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endif
                                                                                            </td>
                                                                                            <td>
                                                                                                @if ($radio->Échographie === 'non')
                                                                                                    {{ $radio->Échographie }}
                                                                                                @else
                                                                                                    <a href="#"
                                                                                                        class="btn btn-primary"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#imageModal{{ $radio->id }}">
                                                                                                        <i
                                                                                                            class="fas fa-image"></i>
                                                                                                        Voir l'image
                                                                                                    </a>

                                                                                                    <!-- Modal pour afficher l'image en taille réelle -->
                                                                                                    <div class="modal fade"
                                                                                                        id="imageModal{{ $radio->id }}"
                                                                                                        tabindex="-1"
                                                                                                        role="dialog"
                                                                                                        aria-labelledby="imageModalLabel{{ $radio->id }}"
                                                                                                        aria-hidden="true">
                                                                                                        <div class="modal-dialog modal-lg"
                                                                                                            role="document">
                                                                                                            <div
                                                                                                                class="modal-content">
                                                                                                                <div
                                                                                                                    class="modal-header">
                                                                                                                    <h5 class="modal-title"
                                                                                                                        id="imageModalLabel{{ $radio->id }}">
                                                                                                                        Image
                                                                                                                        Médicale
                                                                                                                    </h5>
                                                                                                                    <button
                                                                                                                        type="button"
                                                                                                                        class="btn-close"
                                                                                                                        data-bs-dismiss="modal"
                                                                                                                        aria-label="Close"></button>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="modal-body text-center">
                                                                                                                    <img src="{{ asset('images/' . $radio->Échographie) }}"
                                                                                                                        class="img-fluid"
                                                                                                                        alt="Image Médicale">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endif
                                                                                            </td>


                                                                                            <td>
                                                                                                @if ($radio->Médecine_nucléaire === 'non')
                                                                                                    {{ $radio->Médecine_nucléaire }}
                                                                                                @else
                                                                                                    <a href="#"
                                                                                                        class="btn btn-primary"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#imageModal{{ $radio->id }}">
                                                                                                        <i
                                                                                                            class="fas fa-image"></i>
                                                                                                        Voir l'image
                                                                                                    </a>

                                                                                                    <!-- Modal pour afficher l'image en taille réelle -->
                                                                                                    <div class="modal fade"
                                                                                                        id="imageModal{{ $radio->id }}"
                                                                                                        tabindex="-1"
                                                                                                        role="dialog"
                                                                                                        aria-labelledby="imageModalLabel{{ $radio->id }}"
                                                                                                        aria-hidden="true">
                                                                                                        <div class="modal-dialog modal-lg"
                                                                                                            role="document">
                                                                                                            <div
                                                                                                                class="modal-content">
                                                                                                                <div
                                                                                                                    class="modal-header">
                                                                                                                    <h5 class="modal-title"
                                                                                                                        id="imageModalLabel{{ $radio->id }}">
                                                                                                                        Image
                                                                                                                        Médicale
                                                                                                                    </h5>
                                                                                                                    <button
                                                                                                                        type="button"
                                                                                                                        class="btn-close"
                                                                                                                        data-bs-dismiss="modal"
                                                                                                                        aria-label="Close"></button>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="modal-body text-center">
                                                                                                                    <img src="{{ asset('images/' . $radio->Médecine_nucléaire) }}"
                                                                                                                        class="img-fluid"
                                                                                                                        alt="Image Médicale">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endif
                                                                                            </td>

                                                                                            <td>
                                                                                                @if ($radio->Radiologie_interventionnelle === 'non')
                                                                                                    {{ $radio->Radiologie_interventionnelle }}
                                                                                                @else
                                                                                                    <a href="#"
                                                                                                        class="btn btn-primary"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#imageModal{{ $radio->id }}">
                                                                                                        <i
                                                                                                            class="fas fa-image"></i>
                                                                                                        Voir l'image
                                                                                                    </a>

                                                                                                    <!-- Modal pour afficher l'image en taille réelle -->
                                                                                                    <div class="modal fade"
                                                                                                        id="imageModal{{ $radio->id }}"
                                                                                                        tabindex="-1"
                                                                                                        role="dialog"
                                                                                                        aria-labelledby="imageModalLabel{{ $radio->id }}"
                                                                                                        aria-hidden="true">
                                                                                                        <div class="modal-dialog modal-lg"
                                                                                                            role="document">
                                                                                                            <div
                                                                                                                class="modal-content">
                                                                                                                <div
                                                                                                                    class="modal-header">
                                                                                                                    <h5 class="modal-title"
                                                                                                                        id="imageModalLabel{{ $radio->id }}">
                                                                                                                        Image
                                                                                                                        Médicale
                                                                                                                    </h5>
                                                                                                                    <button
                                                                                                                        type="button"
                                                                                                                        class="btn-close"
                                                                                                                        data-bs-dismiss="modal"
                                                                                                                        aria-label="Close"></button>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="modal-body text-center">
                                                                                                                    <img src="{{ asset('images/' . $radio->Radiologie_interventionnelle) }}"
                                                                                                                        class="img-fluid"
                                                                                                                        alt="Image Médicale">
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


                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endif


                                        </ul>
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#detailsModal{{ $patient->id }}">
                                            ajouter d'autre information
                                        </button>
                                </div>
                            </div>
                        </div>
                        <!-- Modèle de fenêtre modale pour afficher les détails du patient -->
                        <div class="modal fade" id="detailsModal{{ $patient->id }}" tabindex="-1" role="dialog"
                            aria-labelledby="detailsModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailsModalLabel">Détails du Patient</h5>
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Formulaire pour les détails du patient -->
                                        <!-- Formulaire pour les détails du patient -->
                                        <form action="{{ route('medical') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <!-- Ajoutez un champ caché pour le patient_id -->
                                            <input type="hidden" name="patient_id" value="{{ $patient->id }}">

                                            <div class="form-group">
                                                <label for="description">Description :</label>
                                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="image">Ajouter une image médicale :</label>
                                                <input type="file" class="form-control-file" id="image"
                                                    name="image">
                                            </div>
                                            <div class="form-group">
                                                <label for="resultat">Résultats des analyses :</label>
                                                <textarea class="form-control" id="resultat" name="resultat" rows="3"></textarea>
                                            </div>
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Fermer</button>
                                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                                        </form>


                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col">
                        <p>Aucun patient trouvé.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var alert = document.getElementById('success-alert');
            var progressBar = document.getElementById('progress-bar');

            // Réduire progressivement la largeur de la barre de progression
            setTimeout(function() {
                progressBar.style.width = '0%';
            }, 100);

            // Faire disparaître l'alerte après 15 secondes
            setTimeout(function() {
                alert.style.display = 'none';
            }, 15000);
        });
    </script>
    <script>

function showCard(id) {

    var cards = document.querySelectorAll('.card.custom-card');
    cards.forEach(function(card) {
        card.style.display = "none";
    });
    var card = document.getElementById('card' + id);
    card.style.display = "block";
}

</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
