<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations sur les laboratoires d'analyse</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
            .icon-btn {
            display: inline-flex;
            align-items: center;
        }
        .icon-btn i {
            margin-right: 10px;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        #medicalanlysislaboratoryinfo {
            margin-top: 10px;
        }
        .table-responsive {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div id="medicalanlysislaboratoryinfo">
            <!-- Ajout de l'icône au titre des biologistes -->
            <h3 class="mb-4"><i class="fas fa-flask"></i> Liste des Biologistes</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nom complet</th>
                            <th>Date de naissance</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Adresse</th>
                            <th>Preuve d'adresse</th>
                            <th>Licence</th>
                            <th>Image du laboratoire</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviewapplicationsformal as $rvappmal)
                        <tr>
                            <form action="{{Route('seedetails')}}" method="post">
                                @csrf
                                <td>{{ $rvappmal->name }} {{ $rvappmal->surname }} <input type="hidden" name="name"value="{{ $rvappmal->name }} {{ $rvappmal->surname }}"></td>
                                <td>{{ $rvappmal->dateofbirth }} <input type="hidden" name="dateofbirth"  value="{{ $rvappmal->dateofbirth }}"></td>
                                <td>{{ $rvappmal->email }} <input type="hidden" name="email" value="{{ $rvappmal->email }}"></td>
                                <td>{{ $rvappmal->role}} <input type="hidden"name="role" value="{{ $rvappmal->role }}"></td>
                                <td>{{ $rvappmal->adress }} <input type="hidden" name="adress" value="{{ $rvappmal->adress }}"></td>
                                <td>{{ $rvappmal->adressproofpic }} <input type="hidden" name="adressproofpic" value="{{ $rvappmal->adressproofpic }}"></td>
                                <td>{{ $rvappmal->licensepic }} <input type="hidden" name="licensepic" value="{{ $rvappmal->licensepic }}"></td>
                                <td>{{ $rvappmal->docorcenterpic }} <input type="hidden" name="docorcenterpic" value="{{ $rvappmal->docorcenterpic }}"></td>
                                <td>
                                        <div class="d-flex">
                                    <button type="submit" class="btn btn-primary me-2">valider</button>
                                    <div class="icon-btn text-primary">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                </div>
    </td>
                            </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
