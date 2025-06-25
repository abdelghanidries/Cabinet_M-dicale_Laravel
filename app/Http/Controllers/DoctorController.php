<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Doctor;
use App\models\patient;
use App\models\MedicalRecord;
use App\models\Appointment;


class DoctorController extends Controller
{
 
 
    //
    public function index()
    {
        $doctor = Doctor::first();
        return view('doctor', compact('doctor'));
    }

    public function dashboard()
    {
        $doctor = Doctor::first();
        $patients_count = Patient::count();
        $medical_records_count = MedicalRecord::count();
        $appointments_count = Appointment::count();
    
        return view('doctor', compact('doctor', 'patients_count', 'medical_records_count', 'appointments_count'));
    }
    

    public function ajouter()
    {
        $doctors = Doctor::all();
        return view('liste_doctor', compact('doctors'));
    }

    public function search(Request $request)
    {
        $speciality = $request->input('speciality');
        $doctors = Doctor::where('speciality', 'LIKE', "%{$speciality}%")->get();

        return view('search', compact('doctors'));
    }
}
