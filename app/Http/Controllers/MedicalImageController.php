<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalImage;
use App\Models\Patient;

class MedicalImageController extends Controller
{
    public function listeCenterImag()
    {
        $patients = Patient::all(); 

        return view('imagerier', compact('patients'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required',
            'patient_id' => 'required|integer|exists:patients,id',
        ]);
    
        $imageName = time().'.'.$request->image->extension();  
        $request->image->move(public_path('images'), $imageName);
    
        // Enregistrement dans la base de données
        MedicalImage::create([
            'image' => $imageName,
            'description' => $request->description,
            'patient_id' => $request->patient_id,
        ]);
    
        return back()
            ->with('success', 'Données bien envoyées.')
            ->with('image', $imageName);
    }
    
    public function showImages()
    {
        $images = MedicalImage::all();
        return view('listeCenterImag', compact('images'));
    }
        
    public function deleteImage($id)
    {
        $image = MedicalImage::findOrFail($id);
    
        // Supprimer l'image du serveur
        if (file_exists(public_path('images/' . $image->image))) {
            unlink(public_path('images/' . $image->image));
        }
    
        $image->delete();
    
        return redirect()->back()->with('success', 'Image supprimée avec succès');
    }
}
