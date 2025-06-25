<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Médicaux</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        /* Ajoutez vos styles personnalisés ici si nécessaire */
        .service-card {
            margin-bottom: 20px;
        }
        .service-card .card-body {
            padding: 20px;
            text-align: center;
        }
        .service-card i {
            font-size: 50px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mt-5">Services Médicaux</h1>
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card service-card">
                    <div class="card-body">
                        <i class="fas fa-user-md"></i>
                        <h5 class="card-title">Consultations Médicales</h5>
                        <p class="card-text">Réservez une consultation avec nos médecins spécialisés.</p>
                        <a href="#" class="btn btn-primary">En savoir plus</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card service-card">
                    <div class="card-body">
                        <i class="fas fa-briefcase-medical"></i>
                        <h5 class="card-title">Examens Médicaux</h5>
                        <p class="card-text">Effectuez des examens pour évaluer votre santé.</p>
                        <a href="#" class="btn btn-primary">En savoir plus</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card service-card">
                    <div class="card-body">
                        <i class="fas fa-pills"></i>
                        <h5 class="card-title">Pharmacie</h5>
                        <p class="card-text">Obtenez vos médicaments et produits pharmaceutiques.</p>
                        <a href="#" class="btn btn-primary">En savoir plus</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS et jQuery (si nécessaire) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
