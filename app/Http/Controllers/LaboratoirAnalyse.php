<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaboratoireImage; 

class LaboratoirAnalyse extends Controller
{
    public function index(){


        return view('Laboratoir');
    }
    public function enregistrer(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Taille maximale de 10 Mo
            'description' => 'required|string',
        ]);

        // Enregistrement de l'image dans la base de données
        $image = new LaboratoireImage();
        $image->description = $request->input('description');

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->store('uploads'); // Stocke l'image dans le dossier "uploads"
            $image->image = $imagePath;
        }

        $image->save();

        return redirect()->back()->with('success', 'Les données ont été enregistrées avec succès.');


        
    }
    public function afficher()
    {
        // Récupérer toutes les images
        $images = LaboratoireImage::all();

        return view('laboratoir', compact('images'));
    }
    
}
