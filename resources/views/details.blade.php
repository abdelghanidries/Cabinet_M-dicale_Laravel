<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>accorder Role</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                @if(session('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
                @endif  
                    <h5 class="card-title text-center">accorder un  Role</h5>
                    <form action="{{ route('grantrole') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <input type="text" class="form-control" name="name" placeholder="Name" value="{{ $name }}">
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="Email" value="{{ $email }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="role" placeholder="Role" value="{{ $role }}">
                        </div>
                        @if($role=="Doctor")
                            <div class="form-group">
                                <input type="text" class="form-control" name="speciality" placeholder="Speciality" value="{{ $speciality }}">
                            </div>
                        @endif
                        <div class="form-group">
                            <input type="text" class="form-control" name="adress" placeholder="Address" value="{{ $adress }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="adressproofpic" placeholder="Address Proof Pic" value="{{ $adressproofpic }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="licensepic" placeholder="License Pic" value="{{ $licensepic }}">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="docpic" placeholder="Doctor/Center Pic" value="{{ $docorcenterpic }}">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
