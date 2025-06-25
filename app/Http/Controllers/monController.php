<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use App\Models\Patient;

use Illuminate\Support\Facades\Auth;

class monController extends Controller
{
 public function store(Request $request)
 {
    

   $request ->validate(['patient-nom' => 'required',
   'patient-prenom' => 'required',
   'patient-email' =>'required',
   'patient-date' => 'required',
   'patient-adresse' => 'required',
   'patient_num' => 'required']

 );
    $patient = new Patient();
   $patient->  nom  = strip_tags( $request->input('patient-nom'));
   $patient->prenom =  strip_tags($request->input('patient-prenom'));
   $patient->email =  strip_tags($request->input('patient-email'));
   $patient->date_naissance = strip_tags( $request->input('patient-date'));
   $patient->adresse =  strip_tags($request->input('patient-adresse'));
   $patient->  patient_num = strip_tags( $request->input('patient_num'));

    $patient ->save();

    return redirect()->route('ajouter')->with('msg','patient bien ajouter');
    }

 /**
  * Display the specified resource.
  */
 

 /**
  * Show the form for editing the specified resource.
  */
     public function edit($id)
     { 
      $patient = Patient::findOrFail($id);
      return view('edit-info-patient', compact('patient'));
     }

  
 /**
  * Update the specified resource in storage.
  */
    public function update(Request $request, $patient)
    {$request ->validate(['patient-nom' => 'required',
     'patient-prenom' => 'required',
     'patient-email' =>'required',
     'patient-date' => 'required',
     'patient-adresse' => 'required',
     'patient_num' => 'required']
    );
    $to_update = Patient::findOrFail($patient);

    $to_update->  nom  = strip_tags( $request->input('patient-nom'));
    $to_update->prenom =  strip_tags($request->input('patient-prenom'));
    $to_update->email =  strip_tags($request->input('patient-email'));
    $to_update->date_naissance = strip_tags( $request->input('patient-date'));
    $to_update->adresse =  strip_tags($request->input('patient-adresse'));
    $to_update->patient_num =  strip_tags($request->input('patient_num'));

    $to_update->save();

   return redirect()->route('ajouter',$patient);

  }

 /**
  * Remove the specified resource from storage.
  */
  public function destroy($patient)
  {
     $to_delete = Patient::findOrFail($patient);
     $to_delete->delete();

     return redirect()->route('ajouter', $patient);
  }



 public function afficherListePatients()
 {
    $patients = Patient::all(); 
    return view('ajouter-patient', ['patients' => $patients]); 
 }

}