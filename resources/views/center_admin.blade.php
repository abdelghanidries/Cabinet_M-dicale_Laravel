<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations sur les centres de diagnostic médical</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Ajout de Font Awesome -->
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
        .page-title {
            margin-top: 20px;
        }
        .table-responsive {
            margin-top: 20px;
        }
        #medicaldiagnosticimagingcenterinfo {
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <!-- Contenu de la section des informations des médecins -->
            <div class="col-md-13">
                <div id="medicaldiagnosticimagingcenterinfo">
                    <h3  class="page-title"> <i class="fa-regular fa-list-dropdown"></i> liste des demandes des radiologues <i class="fas fa-x-ray"></i> </h3>
                    <a href="{{route('centerr')}}"><h4>voir la liste des radiologue<h4></a><br>

                    <div class="table-responsive">

                        <table class="table table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>FullName</th>
                                    <th>Date of Birth</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Address</th>
                                    <th>Proof of Address</th>
                                    <th>License</th>
                                    <th>Picture of center</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody style="overflow-y: scroll; max-height: 400px;">
                                @foreach($reviewapplicationsformdic as $rvappmdic)
                                <tr>
                                    <form action="{{Route('seedetails')}}" method="post">
                                        @csrf
                                        <td>{{ $rvappmdic->name }} {{ $rvappmdic->surname }} <input type="hidden" name="name" value="{{ $rvappmdic->name }} {{ $rvappmdic->surname }}"></td>
                                        <td>{{ $rvappmdic->dateofbirth }} <input type="hidden" name="dateofbirth" value="{{ $rvappmdic->dateofbirth }}"></td>
                                        <td>{{ $rvappmdic->email }} <input type="hidden" name="email" value="{{ $rvappmdic->email }}"></td>
                                        <td>{{ $rvappmdic->role}} <input type="hidden" name="role" value="{{ $rvappmdic->role }}"></td>
                                        <td>{{ $rvappmdic->adress }} <input type="hidden" name="adress" value="{{ $rvappmdic->adress }}"></td>
                                        <td>{{ $rvappmdic->adressproofpic }} <input type="hidden" name="adressproofpic" value="{{ $rvappmdic->adressproofpic }}"></td>
                                        <td>{{ $rvappmdic->licensepic }} <input type="hidden"name="licensepic" value="{{ $rvappmdic->licensepic }}"></td>
                                        <td>{{ $rvappmdic->docorcenterpic }} <input type="hidden" name="docorcenterpic"value="{{ $rvappmdic->docorcenterpic }}"></td>
                                        <!-- <td><button type="submit" class="btn btn-primary"> <i class="fas fa-cogs"></i> Action</button></td> -->
                                      <td>
                                        <div class="d-flex">
                                    <button type="submit" class="btn btn-primary me-2">Action</button>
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
        </div>
    </div>
</body>
</html>
