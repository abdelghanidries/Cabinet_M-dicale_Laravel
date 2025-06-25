<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\MedicalRecord;
class MedicalRecordController extends Controller
{
    //
    public function store(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'description' => 'required',
        'resultat' => 'required',
        'patient_id' => 'required', // Ajoutez un validation pour le patient_id
    ]);

    $imageName = time() . '.' . $request->image->extension();
    $request->image->move(public_path('images'), $imageName);

    // Enregistrement dans la base de données
    MedicalRecord::create([
        'image' => $imageName,
        'description' => $request->description,
        'resultat' => $request->resultat,
        'patient_id' => $request->patient_id, // Assurez-vous d'inclure le patient_id
    ]);

    return back()
        ->with('success', 'donnees bien envoyes.')
        ->with('image', $imageName);
}

    // public function index()
    // {
    //     $patients = Patient::with('dossiersMedicaux')->get();
    //     return view('dossiermedicale', compact('patients'));
    // }
}
    

