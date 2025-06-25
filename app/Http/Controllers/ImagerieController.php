<?php

namespace App\Http\Controllers;
use App\Models\Patient;
use App\Models\DossierP;
use Illuminate\Http\Request;
use App\Models\MedicalImage;
use App\Models\Mal;



class ImagerieController extends Controller
{
    // public function index(){


    //     return view('imagerier');
    // }

   
    public function upload(Request $request, $patient_id)
    {
        // Validation de l'image
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Assurez-vous que vous avez assez d'espace pour stocker l'image
        ]);

        // Enregistrement de l'image dans un répertoire
        $imageName = time().'.'.$request->image->extension();  
        $request->image->move(public_path('images'), $imageName);

        // Enregistrement des données dans la table "dossier_p"
        $dossier = new DossierP();
        $dossier->nom = $request->nom;
        $dossier->prenom = $request->prenom;
        $dossier->date_naissance = $request->date_naissance;
        $dossier->image = $imageName; // Assurez-vous que le nom de la colonne est correct
        $dossier->save();

        return back()->with('success','Image téléchargée avec succès.');
    }


    public function index()
    {
        $dossiers = DossierP::all();
        return view('dossiermedicale', ['dossiers' => $dossiers]);
    }

    public function essayer(){

     return view('essayer');

    }

    
    public function ajouter() {
       
    
        $medicaldiagnosticimagingcenter = Mal::all();
        
    
        return view('liste_radiologue', compact('medicaldiagnosticimagingcenter'));
    }
}

