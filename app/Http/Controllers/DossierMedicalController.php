<?php


namespace App\Http\Controllers;

use App\Models\DossierMedical;
use App\Models\Patient;
use App\Models\Hematology;
use App\Models\Imageirie;
use App\models\MedicalRecord;

use Illuminate\Http\Request;


class DossierMedicalController extends Controller
{

    public function index()
    {
        // Récupérer tous les patients
        $patients = Patient::all();
        $listeanalpat = Hematology::all();
        $radioSansOui = Imageirie::where(function ($query) {
            $query->where('IRM', '!=', 'oui')
                  ->where('Tomodensitométrie', '!=', 'oui')
                  ->where('Échographie', '!=', 'oui')
                  ->where('Médecine_nucléaire', '!=', 'oui')
                  ->where('Radiologie_interventionnelle', '!=', 'oui');
        })->get();

        // Retourner la vue avec les données des patients
        return view('dossier', compact('patients','listeanalpat','radioSansOui'));
    }





}
