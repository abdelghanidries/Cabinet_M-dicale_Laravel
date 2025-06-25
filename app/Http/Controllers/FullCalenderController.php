<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\patient;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\View;


use Illuminate\Support\Facades\Validator; 

use Illuminate\Support\Facades\Log;


class FullCalenderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $events = Event::select('id', 'title', 'start', 'end', 'doctor_id')
                ->with('doctor:id,name,speciality')
                ->get();
    
            return response()->json($events);
        }
    
        return view('full-calender');
    }
    
    public function action(Request $request)
    {
     
    
        if ($request->type == 'add') {
            $validator = Validator::make($request->all(), [
                'doctor_name' => 'required|string|max:255',
                'speciality' => 'required|string|max:255',
                'appointment_datetime' => 'required|date',
                'name_user' => 'required|string|max:255',
                'dateOfB_user' => 'required|date',
                'doctor_id' => 'required|integer',
                'user_id' => 'required|integer',
            ]);
    
            if ($validator->fails()) {
                Log::error('Validation error: ', $validator->errors()->toArray());
                return response()->json(['error' => 'Validation error', 'messages' => $validator->errors()], 400);
            }
    
            try {
                $appointment = new Appointment;
                $appointment->doctor_name = $request->doctor_name;
                $appointment->speciality = $request->speciality;
                $appointment->appointment_datetime = $request->appointment_datetime;
                $appointment->name_user = $request->name_user;
                $appointment->dateOfB_user = $request->dateOfB_user;
                $appointment->doctor_id = $request->doctor_id;
                $appointment->user_id = $request->user_id;
    
                $appointment->save();
              


                Event::where('doctor_id', $request->doctor_id)
                ->where('start', '<=', $request->appointment_datetime)
                ->where('end', '>=', $request->appointment_datetime)
                ->delete();


                return response()->json(['success' => 'Rendez-vous enregistré avec succès']);
            } catch (\Exception $e) {
                Log::error('Error saving appointment: ', ['error' => $e->getMessage()]);
                return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
            }
        }
    
        return response()->json(['error' => 'Type d\'action non reconnu'], 400);
        
    }
    
    
public function showAppointments()
{
    $appointments = Appointment::with('doctor')->get();
    
    return View::make('appointments', ['appointments' => $appointments]);
}
    public function show($id)
    {
        try {
            $user = User::findOrFail($id);
            return response()->json($user);
        } catch (\Exception $e) {
            return response()->json(['error' => 'User not found or other error: ' . $e->getMessage()], 500);
        }
    }

    public function rendezVousPris()
    {
        $events = Event::with(['patient', 'doctor'])->get();
        return view('rendez-vous-prise', compact('events'));
    }




    public function getPatient($id)
{
    $patient = Patient::find($id);
    
    return response()->json($patient);
}




public function store(Request $request)
{
    
    $validatedData = $request->validate([
        'title' => 'required|string',
        'doctor_id'=>'required|integer',
        'start' => 'required|date',
        'end' => 'required|date|after:start',
    ]);

    
    $event = Event::create($validatedData);

    return redirect()->route('event')->with('succee', 'rendez-vous ajouter avec succès.');
}




public function createEventForm()
{
    $doctorId = Auth::id();
    return view('ajouter_event', compact('doctorId'));
}



public function create()
{
    return view('ajouter_event');
}

}
