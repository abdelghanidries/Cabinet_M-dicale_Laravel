<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('css/pation.css') }}">
</head>
<body class="antialiased">
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-primary">
        <div class="container">
            <a class="navbar-brand text-white text-start" href="#">modification des info</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Nos services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Prendre rendez-vous</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Gestion des patients</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Contactez-nous</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title mb-4">Modifier les informations d'un patient</h1>
                    <form action="{{ route('patients.update', ['id' => $patient->id]) }}" method="post" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="patient-nom" class="form-label">Nom Patient</label>
                            <input id="patient-nom" name="patient-nom" value="{{ $patient->nom }}" type="text" class="form-control" required>
                            <div class="invalid-feedback">
                                Veuillez saisir le nom du patient.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="patient-prenom" class="form-label">Prenom Patient</label>
                            <input id="patient-prenom" name="patient-prenom" value="{{ $patient->prenom }}" type="text" class="form-control" required>
                            <div class="invalid-feedback">
                                Veuillez saisir le prénom du patient.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="patient-Num" class="form-label">Numero telephone patient</label>
                            <input id="patient-Num" name="patient_num" value="{{ $patient->patient_num }}" type="text" class="form-control" required>
                            <div class="invalid-feedback">
                                Veuillez saisir le numéro de téléphone du patient.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="patient-email" class="form-label">Email Patient</label>
                            <input id="patient-email" name="patient-email" value="{{ $patient->email }}" type="email" class="form-control" required>
                            <div class="invalid-feedback">
                                Veuillez saisir une adresse email valide.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="patient-date" class="form-label">Date Naissance Patient</label>
                            <input id="patient-date" name="patient-date" value="{{ $patient->date_naissance }}" type="date" class="form-control" required>
                            <div class="invalid-feedback">
                                Veuillez saisir la date de naissance du patient.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="patient-adresse" class="form-label">Adresse Patient</label>
                            <input id="patient-adresse" name="patient-adresse" value="{{ $patient->adresse }}" type="text" class="form-control" required>
                            <div class="invalid-feedback">
                                Veuillez saisir l'adresse du patient.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Valider</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
        // Fonction pour afficher le message de confirmation après la soumission du formulaire
        function showSuccessMessage() {
            // Créez un élément de message
            var messageElement = document.createElement('div');
            messageElement.classList.add('alert', 'alert-success', 'mt-3');
            messageElement.textContent = 'Les informations du patient ont été mises à jour avec succès.';

            // Insérez le message avant le formulaire
            var formElement = document.querySelector('form');
            formElement.parentNode.insertBefore(messageElement, formElement.nextSibling);

            // Effacez le message après quelques secondes
            setTimeout(function() {
                messageElement.remove();
            }, 7000); // 7000 ms = 7 secondes
        }

        // Attachez la fonction showSuccessMessage à l'événement de soumission du formulaire
        document.addEventListener('DOMContentLoaded', function() {
            var formElement = document.querySelector('form');
            formElement.addEventListener('submit', function(event) {
                // Empêcher le comportement par défaut du formulaire (rechargement de la page)
                event.preventDefault();
                // Afficher le message de confirmation
                showSuccessMessage();
                // Soumettre le formulaire
                formElement.submit();
            });
        });
    </script>

    <!-- Bootstrap JS et Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<footer class="mt-5">
    <div class="container">
        <p class="text-center">Cabinet médical</p>
    </div>
</footer>

<!-- Bootstrap JS et Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
