<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rendez-vous pris</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        @media (max-width: 768px) {
            table {
                overflow-x: auto;
                display: block;
            }
        }
       
        .container {
            max-width: 600px;
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        .btn-primary {
            width: 100%;
            font-size: 16px;
            padding: 12px;
        }
        .card{
          background: #007bff;

        }
        span{

            color:green;
        }
        .custom-sidebar {
            margin-top: 55px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background-color: #343a50;
            color: white;
            padding-top: 3rem;
        }

        .custom-main-content {
            margin-left: 250px;
            padding: 2rem;
        }

        .custom-card {
            background-color: blue;
            color: white;
        }

        .nav-link {
            color: #6cd14d;
        }

        @media (max-width: 768px) {
            .custom-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .custom-main-content {
                margin-left: 0;
            }
        }

        @media (min-width: 768px) {
            .navbar .navbar-collapse {
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Liste des rendez-vous pris</h1>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Titre</th>
                        <th scope="col">Date et heure de début</th>
                        <th scope="col">Date et heure de fin</th>
                        <th scope="col">Patient</th>
                        <th scope="col">Médecin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->start }}</td>
                        <td>{{ $event->end }}</td>
                        <td>{{ $event->patient->name }}</td>
                        <td>{{ $event->doctor->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
