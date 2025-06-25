<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <title>Prendre un rendez-vous</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/locale/fr.js"></script>


    

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>

</head>
<body>
    <div class="container">
        <h1 class="text-center text-primary"><u>Prendre un rendez-vous</u> </h1>
        <div id="calendar"></div>
    </div>

    <div class="modal fade" id="doctorDetailsModal" tabindex="-1" role="dialog" aria-labelledby="doctorDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="doctorDetailsModalLabel">Détails du rendez-vous</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="doctorDetails">
                    
                    <p><strong>Nom medecin :</strong> <span id="doctorName"></span></p>
                    <p><strong>Spécialité :</strong> <span id="doctorSpecialty"></span></p>
                    <p><strong>Date et heure du rendez-vous :</strong> le <span id="appointmentDateTime"></span></p>
                    <input type="hidden" id="doctorId" name="doctor_id">

                    @if(Auth::check())
    <input type="hidden" id="user_id" value="{{ Auth::user()->id }}">
    <button id="btnReserver">Réserver</button>
@endif

                </div>
            </div>
        </div>
    </div>
</div>
@if(Auth::check())
<script>
    var user = {
        id: "{{ Auth::user()->id }}",
        name: "{{ Auth::user()->name }}",
        birthday: "{{ Auth::user()->birthday ? \Carbon\Carbon::parse(Auth::user()->birthday)->format('Y-m-d') : '' }}"
    };
</script>
@endif




    <script>
       $(document).ready(function () {
    var calendar = $('#calendar').fullCalendar({
        editable:true,
        
        header:{
            left:'prev,next today',
            center:'title',
            right:'month,agendaWeek,agendaDay'
        },
        locale: 'fr',
        firstDay:0,
        hiddenDays:[5,6],
        events:'/full-calender',
        selectable:true,
        selectHelper: true,
        select:function(start, end, allDay) {
            $('#title').val('');
            $('#start').val(moment(start).format('YYYY-MM-DDTHH:mm'));
            $('#end').val(moment(end).format('YYYY-MM-DDTHH:mm'));
            $('#modal-add').modal('show');
        },
        eventClick: function(calEvent, jsEvent, view) {
            $('#doctorName').text(calEvent.doctor.name);
            $('#doctorSpecialty').text(calEvent.doctor.speciality);
            $('#appointmentDateTime').text(moment(calEvent.start).format('YYYY-MM-DD HH:mm'));
            $('#doctorId').val(calEvent.doctor_id); 
            $('#doctorDetailsModal').modal('show');
        }
    });

    $('#btnReserver').click(function () {
    var userId = user.id;
    console.log('User ID:', userId);

    if (!user.birthday) {
        alert('La date de naissance de l\'utilisateur n\'est pas définie.');
        return;
    }

    var requestData = {
        doctor_name: $('#doctorName').text(),
        speciality: $('#doctorSpecialty').text(),
        appointment_datetime: $('#appointmentDateTime').text(),
        user_id: userId,
        name_user: user.name,
        dateOfB_user: user.birthday,
        doctor_id: $('#doctorId').val(),
        type: 'add',
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    console.log('Request Data:', requestData);

    $.ajax({
        url: "/full-calender/action",
        type: "POST",
        data: requestData,
        success: function (data) {
            if (data.error) {
                alert(data.error);
            } else {
                $('#calendar').fullCalendar('refetchEvents');
                $('#doctorDetailsModal').modal('hide');
                alert("Le rendez-vous a été pris avec succès");
            }
        },
        error: function (xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
});



    });    
    </script>
</body>
</html>
