<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Imageirie;
use Hash;

class notificationimageriemedicale extends Controller
{

    public function calculacentreimagerie() {
        $nbrimagerie = Imageirie::count();

        // Compter les lignes contenant "oui" ou "non" dans les colonnes spécifiées
        $countOuiOrNon = Imageirie::where(function ($query) {
            $query->whereIn('IRM', ['oui', 'non'])
                  ->whereIn('Tomodensitométrie', ['oui', 'non'])
                  ->whereIn('Échographie', ['oui', 'non'])
                  ->whereIn('Médecine_nucléaire', ['oui', 'non'])
                  ->whereIn('Radiologie_interventionnelle', ['oui', 'non']);
        })->count();

        // Récupérer toutes les analyses
        $listeimagerie = Imageirie::where(function ($query) {
            $query->whereIn('IRM', ['oui', 'non'])
                  ->whereIn('Tomodensitométrie', ['oui', 'non'])
                  ->whereIn('Échographie', ['oui', 'non'])
                  ->whereIn('Médecine_nucléaire', ['oui', 'non'])
                  ->whereIn('Radiologie_interventionnelle', ['oui', 'non']);
        })->get();

        return view('lisste_radio_patient', compact('nbrimagerie', 'countOuiOrNon', 'listeimagerie'));
    }

    public function calculdemandecentreimagerie() {

        // Récupérer les lignes ne contenant pas "oui" dans les colonnes spécifiées
        $radioSansOui = Imageirie::where(function ($query) {
            $query->where('IRM', '!=', 'oui')
                  ->where('Tomodensitométrie', '!=', 'oui')
                  ->where('Échographie', '!=', 'oui')
                  ->where('Médecine_nucléaire', '!=', 'oui')
                  ->where('Radiologie_interventionnelle', '!=', 'oui');
        })->get();

        // Compter les lignes ne contenant pas "oui" dans les colonnes spécifiées
        $countNotOui = Imageirie::where(function ($query) {
            $query->where('IRM', '!=', 'oui')
                  ->where('Tomodensitométrie', '!=', 'oui')
                  ->where('Échographie', '!=', 'oui')
                  ->where('Médecine_nucléaire', '!=', 'oui')
                  ->where('Radiologie_interventionnelle', '!=', 'oui');
        })->count();

        return view('liste_demande_valider_imagerie', compact('radioSansOui', 'countNotOui'));
    }

   
}
