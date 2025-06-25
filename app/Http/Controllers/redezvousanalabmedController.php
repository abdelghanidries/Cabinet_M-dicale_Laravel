<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Hematology;;
use Hash;

class redezvousanalabmedController extends Controller
{


    public function anallabmed(Request $request){

        $anallyselabmed = new Hematology();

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
    $anallyselabmed->globules_rouges = $request->has('globules_rouges') ? 'oui' : 'non';
    $anallyselabmed->teneur_hemoglobine = $request->has('teneur_hemoglobine') ? 'oui' : 'non';
    $anallyselabmed->hematocrite = $request->has('hematocrite') ? 'oui' : 'non';
    $anallyselabmed->globules_blancs = $request->has('globules_blancs') ? 'oui' : 'non';
    $anallyselabmed->formule_leucocytaire = $request->has('formule_leucocytaire') ? 'oui' : 'non';
    $anallyselabmed->plaquettes = $request->has('plaquettes') ? 'oui' : 'non';
        $anallyselabmed->save();
        //$userinserted= signuserup::insert(['name'=>$name,'surname'=>$surname,'birthday'=>$birthday,'email'=>$email,'password'=>$password]);
        // Ajouter un message de succès dans la session
     $request->session()->flash('success', "Demande effectuée avec succès pour le patient ID: {$anallyselabmed->idpatient}, Nom: {$anallyselabmed->nompatient}");

        return redirect()->route('dossiermedicale.index');

    }
    public function edit($id)
    {
        $lap = Hematology::findOrFail($id);
        return view('notification_formulaire_analyse_lab_medicale', compact('lap'));
    }
    //
    public function update(Request $request,  $lap){

      $to_update = Hematology::findOrFail($lap);

      $to_update->iddoctor =strip_tags($request->input('iddoctor'));
      $to_update->nomdoctor	=strip_tags($request->input('nomadoctor'));
      $to_update->idpatient	=strip_tags($request->input('idpatient'));
      $to_update->nompatient= strip_tags($request ->input('nompatient'));
      $to_update->globules_rouges=strip_tags($request->input('globules_rouges'));
      $to_update->teneur_hemoglobine=strip_tags($request->input('teneur_hemoglobine'));
      $to_update->hematocrite=strip_tags($request->input('hematocrite'));
      $to_update->globules_blancs=strip_tags($request->input('globules_blancs'));
      $to_update->formule_leucocytaire=strip_tags($request->input('formule_leucocytaire'));
      $to_update->plaquettes=strip_tags($request->input('plaquettes'));

      $to_update->save();
      $request->session()->flash('valider', "l'operation effectuée avec succès pour le patient ID: {$to_update->idpatient}, Nom: {$to_update->nompatient}");

      return redirect()->route('calculdemandevalideranal', $lap);

    }
}
