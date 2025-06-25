<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Hematology;
use Hash;

class notificationanalyseController extends Controller
{

    public function calculanalyselab() {
        $nbranalyse = Hematology::count();

        // Compter les lignes contenant "oui" ou "non" dans les colonnes spécifiées
        $countOuiOrNon = Hematology::where(function ($query) {
            $query->whereIn('globules_rouges', ['oui', 'non'])
                  ->whereIn('teneur_hemoglobine', ['oui', 'non'])
                  ->whereIn('hematocrite', ['oui', 'non'])
                  ->whereIn('globules_blancs', ['oui', 'non'])
                  ->whereIn('formule_leucocytaire', ['oui', 'non'])
                  ->whereIn('plaquettes', ['oui', 'non']);
        })->count();

        // Récupérer toutes les analyses
       // $listeanalpat = Hematology::all();

       $listeanalpat = Hematology::where(function ($query) {
            $query->whereIn('globules_rouges', ['oui', 'non'])
                  ->whereIn('teneur_hemoglobine', ['oui', 'non'])
                  ->whereIn('hematocrite', ['oui', 'non'])
                  ->whereIn('globules_blancs', ['oui', 'non'])
                  ->whereIn('formule_leucocytaire', ['oui', 'non'])
                  ->whereIn('plaquettes', ['oui', 'non']);
        })->get();

        return view('lisste_ana_patient', compact('nbranalyse', 'countOuiOrNon', 'listeanalpat'));
    }

    public function calculdemandevalideranal() {


        // Récupérer les lignes ne contenant pas "oui" dans les colonnes spécifiées
    $analysesSansOui = Hematology::where(function ($query) {
        $query->where('globules_rouges', '!=', 'oui')
              ->where('teneur_hemoglobine', '!=', 'oui')
              ->where('hematocrite', '!=', 'oui')
              ->where('globules_blancs', '!=', 'oui')
              ->where('formule_leucocytaire', '!=', 'oui')
              ->where('plaquettes', '!=', 'oui');
    })->get();

        // Compter les lignes ne contenant pas "oui" dans les colonnes spécifiées
        $countNotOui = Hematology::where(function ($query) {
            $query->where('globules_rouges', '!=', 'oui')
                  ->where('teneur_hemoglobine', '!=', 'oui')
                  ->where('hematocrite', '!=', 'oui')
                  ->where('globules_blancs', '!=', 'oui')
                  ->where('formule_leucocytaire', '!=', 'oui')
                  ->where('plaquettes', '!=', 'oui');
        })->count();

        return view('liste_demande-valider_analyse', compact('analysesSansOui', 'countNotOui'));
    }



}
