<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Imageirie;;
use Hash;

class rdvimgriemed extends Controller
{


    public function centreimagerie(Request $request){

        $anallyselabmed = new Imageirie();

        $anallyselabmed->iddoctor =strip_tags($request->input('iddoctor'));
        $anallyselabmed->nomdoctor=strip_tags($request->input('nomadoctor'));
        $anallyselabmed->idpatient=strip_tags($request->input('idpatient'));
        $anallyselabmed->nompatient	= strip_tags($request ->input('nompatient'));
        /*
        $anallyselabmed->globules_rouges=strip_tags($request->input('globules_rouges'));
        $anallyselabmed->teneur_hemoglobine=strip_tags($request->input('teneur_hemoglobine'));
        $anallyselabmed->hematocrite=strip_tags($request->input('hematocrite'));
        $anallyselabmed->globules_blancs=strip_tags($request->input('globules_blancs'));
        $anallyselabmed->formule_leucocytaire=strip_tags($request->input('formule_leucocytaire'));
        $anallyselabmed->plaquettes=strip_tags($request->input('plaquettes'));*/

        // Vérifiez si la case à cocher a été cochée, si oui, définissez la valeur sur "oui", sinon sur "non"
    $anallyselabmed->IRM = $request->has('IRM') ? 'oui' : 'non';
    $anallyselabmed->Tomodensitométrie = $request->has('Tomodensitométrie') ? 'oui' : 'non';
    $anallyselabmed->Échographie = $request->has('Échographie') ? 'oui' : 'non';
    $anallyselabmed->Médecine_nucléaire = $request->has('Médecine_nucléaire') ? 'oui' : 'non';
    $anallyselabmed->Radiologie_interventionnelle = $request->has('Radiologie_interventionnelle') ? 'oui' : 'non';

        $anallyselabmed->save();
        //$userinserted= signuserup::insert(['name'=>$name,'surname'=>$surname,'birthday'=>$birthday,'email'=>$email,'password'=>$password]);
        $request->session()->flash('valider', "Demande pour les radios effectuée avec succès pour le patient ID: {$anallyselabmed->idpatient}, Nom: {$anallyselabmed->nompatient}");

        return redirect()->route('dossiermedicale.index');

    }
    public function edit($id)
    {
        $radio = Imageirie::findOrFail($id);
        return view('valisderradio', compact('radio'));
    }
    //
    public function update(Request $request, $radio)
{
    // Récupérer l'enregistrement à mettre à jour
    $to_update = Imageirie::findOrFail($radio);

    // Validation conditionnelle des champs de fichiers
    $request->validate([
        'IRM' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'Tomodensitométrie' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'Échographie' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'Médecine_nucléaire' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'Radiologie_interventionnelle' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Traitement des champs d'images
    if ($request->hasFile('IRM')) {
        $IRM = time() . '_IRM.' . $request->IRM->extension();
        $request->IRM->move(public_path('images'), $IRM);
        $to_update->IRM = $IRM;
    }

    if ($request->hasFile('Tomodensitométrie')) {
        $Tomodensitométrie = time() . '_Tomodensitométrie.' . $request->Tomodensitométrie->extension();
        $request->Tomodensitométrie->move(public_path('images'), $Tomodensitométrie);
        $to_update->Tomodensitométrie = $Tomodensitométrie;
    }

    if ($request->hasFile('Échographie')) {
        $Échographie = time() . '_Échographie.' . $request->Échographie->extension();
        $request->Échographie->move(public_path('images'), $Échographie);
        $to_update->Échographie = $Échographie;
    }

    if ($request->hasFile('Médecine_nucléaire')) {
        $Médecine_nucléaire = time() . '_Médecine_nucléaire.' . $request->Médecine_nucléaire->extension();
        $request->Médecine_nucléaire->move(public_path('images'), $Médecine_nucléaire);
        $to_update->Médecine_nucléaire = $Médecine_nucléaire;
    }

    if ($request->hasFile('Radiologie_interventionnelle')) {
        $Radiologie_interventionnelle = time() . '_Radiologie_interventionnelle.' . $request->Radiologie_interventionnelle->extension();
        $request->Radiologie_interventionnelle->move(public_path('images'), $Radiologie_interventionnelle);
        $to_update->Radiologie_interventionnelle = $Radiologie_interventionnelle;
    }

    // Mise à jour des autres champs
    $to_update->iddoctor = strip_tags($request->input('iddoctor'));
    $to_update->nomdoctor = strip_tags($request->input('nomadoctor'));
    $to_update->idpatient = strip_tags($request->input('idpatient'));
    $to_update->nompatient = strip_tags($request->input('nompatient'));

    $to_update->save();

    $request->session()->flash('valider', "votre validation effectuée  pour les radios effectuée avec succès pour le patient ID: {$to_update->idpatient}, Nom: {$to_update->nompatient}");
    return redirect()->route('calculdemandecentreimagerie', $radio);
}

}
