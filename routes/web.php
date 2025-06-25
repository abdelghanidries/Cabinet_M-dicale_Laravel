<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\signupnewusers;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SubmitReviewforRoleController;
use App\Http\Controllers\seeDetailsController;
use App\Http\Controllers\monController;
use App\HTTP\Controllers\myController;
use App\HTTP\Controllers\DoctorController;
use App\HTTP\Controllers\ImagerieController;
use App\HTTP\Controllers\LaboratoirAnalyse;
use App\HTTP\Controllers\MedicalImageController;
use App\HTTP\Controllers\RoleController;
use App\HTTP\Controllers\MedicalRecordController;
use App\Http\Controllers\FullCalenderController;
use App\Http\Controllers\notificationimageriemedicale;
use App\Http\Controllers\notificationanalyseController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;





use App\Models\User;
use App\Models\Admin ;
use App\Models\doctor;
use App\Models\ReviewDemand ;
use App\models\DossierMedical;
use App\models\Event;
use App\Models\Imageirie;
use App\HTTP\Controllers\redezvousanalabmedController;
use App\HTTP\Controllers\rdvimgriemed; 
use Illuminate\Auth\Middleware\Authenticate;
use App\Http\Controllers\DossierMedicalController;
use App\Models\Patient;
use App\models\consultation;
use App\models\mal;



Route::get('/inscription',  function () {
    return view ('inscription');
})->name('inscription');



Route::get('/connexion', function () {
    return view ('connexion');
})->name('connexion');





   

Route::get('/admin', function () {
    
    $reviewapplicationsfordoctors = DB::select('select * from review_demands where role="Doctor"');
    $reviewapplicationsformdic = DB::select('select * from review_demands where role="Medical Diagnostic Imaging Manager"');
    $reviewapplicationsformal = DB::select('select * from review_demands where role="Medical Anlysis Laboratory Manager"');

    return view('admin')->with('reviewapplicationsfordoctors',$reviewapplicationsfordoctors)
    ->with('reviewapplicationsformdic',$reviewapplicationsformdic)
    ->with('reviewapplicationsformal',$reviewapplicationsformal);
})->middleware(['web', 'auth.isadmin'])->name('admin');


Route::get('/', function () {
    $doctors = Doctor::all();
    return view('home')->with('doctors', $doctors);
})->name('home');


Route::get('/Profile', function () { return view('profilepage');})->name('profilepage')->middleware('auth');
Route::prefix('Profile')->middleware('auth')->group(function(){
Route::get('/ChangePassword', function () { return view('changepassword');})->name('changepassword');
Route::get('/SubmitAccountforRole', function () { return view('submitaccountforrole');})->name('submitaccountforrole');
});


Route::get('/docpat', function () {
    return view('ajouter-patient');
})->name('ajt');




Route::post('/ajouter',[monController::class,'store'])->name('ajouter');

Route::get('/ajouter', [monController::class, 'afficherListePatients'])->name('afficher.liste.patients');


Route::get('/patients/{id}/edit', [monController::class, 'edit'])->name('patients.edit');
Route::put('/patients/{id}', [monController::class, 'update'])->name('patients.update');
Route::delete('/patients/{patient}', [monController::class, 'destroy'])->name('patients.destroy');



//after routing to connexion were going to hit the controller///////////////////////////////////////////////

Route::post('/register',[signupnewusers::class,'signup'])->name('after-subscription');
Route::post('/logginin',[LoginController::class,'authenticateUser'])->name('login');
Route::post('/loggedout',[LoginController::class,'Logout'])->name('logout');
Route::post('/Reviewsubmitted',[SubmitReviewforRoleController::class,'submit'])->name('submitReview');
Route::post('/seeDetailsDocs',[seeDetailsController::class,'showdoc'])->name('seedetailsdoc');
Route::post('/seeDetails',[seeDetailsController::class,'show'])->name('seedetails');

Route::post('/RoleGranted',[seeDetailsController::class,'grantRole'])->name('grantrole');

///////////////////////////////////////////////doctor//////////////////////////////////////////////////////

Route::get('/medecin_admin', function() {
    $reviewapplicationsfordoctors = DB::select('select * from review_demands where role ="Doctor"');
    return view('medecin_admin')->with('reviewapplicationsfordoctors',$reviewapplicationsfordoctors);
})->name('medecin_admin');


// Définir une seule route pour /doctordashboard
Route::get('/doctordashboard', [DoctorController::class, 'dashboard','index'],function(){

    return view('doctor');
}
)
    ->middleware('auth:doctor')
    ->name('doctor.dashboard');




Route::get('/listesDoc',[DoctorController::class,'ajouter'])->name('liste_doc');
Route::get('/search', [DoctorController::class, 'search'])->name('search');




/////////////////////////////////////center d'imagerier////////////////////////////////////////////////


Route::get('/imagerie',[MedicalImageController::class, 'listeCenterImag'], function () {
    return view('imagerier');
})->middleware('auth:medicaldiagnosticimagingcenter')->name('imagerier');

Route::get('/center_admin', function() {
    $reviewapplicationsformdic = DB::select('select * from review_demands where role="Medical Diagnostic Imaging Manager"');
    return view('center_admin')->with('reviewapplicationsformdic',$reviewapplicationsformdic);
})->name('center');

// Route::get('/imagery', [MedicalImageController::class, 'listeCenterImag'])->name('listeCenterImag');



Route::get('/liste_radiologue',[ImagerieController::class,'ajouter'])->name('centerr');


////////////////////////////////////////// dossier medicale///////////////////////////////////////////

Route::post('/upload-image/{patient_id}', [ImagerieController:: class ,'upload'])->name('upload_image');

Route::get('/dossier', [ImagerieController::class,'index'])->name('dossier.index');

//////////////dossier patient///////////////////////////////////////////////////////////////////////

Route::post('/medical', [MedicalRecordController::class,'store'])->name('medical');

Route::get('/dossiermedicale', [MedicalRecordController::class, 'index'])->name('dossiermedicale.index');


Route::post('/upload', [MedicalImageController::class, 'upload'])->name('upload_a');

//////////page liste/////////////////////////////////////////////////////////////////////////////////////////

Route::get('/liste', [MedicalImageController::class,'showImages'])->name('listeCenter');


Route::delete('/delete/{id}', [MedicalImageController::class, 'deleteImage'])->name('delete_image');

// Route pour le tableau de bord du laboratoire d'analyse médicale////////////////////////////////////////////

Route::get('/laboratoire_admin', function() {
    $reviewapplicationsformal = DB::select('select * from review_demands where role="Medical Anlysis Laboratory Manager"');
    return view('laboratoir_admin')->with('reviewapplicationsformal',$reviewapplicationsformal);
})->name('laboratoir');



Route::get('/Laboratoir', function () {
    return view('Laboratoir');
})->middleware('auth:medicalanalysislaboratory')->name('laboratoire');




///////////////////////gestion des rendez-vous//////////////////////////////////////////////////////


Route::get('/prender_rdv/{id}',[LoginController::Class,'prender_rdv'])->name('prender_rdv');

Route::get('/gestion-rdv', [myController::class, 'index'])->name('gestion-rdv');

Route::delete('/gestion-rdv/{id}', [myController::class, 'destroy'])->name('rendez_vous.destroy');

Route::post('/rdv',[myController::class,'store'])->name('prdrdv');

Route::get('/rdv',[myController::class,'show']);


//////////////////////////////////////////////////////////////////////////////////////////////////



Route::get('/dossiermedicale', [DossierMedicalController::class, 'index'])->name('dossiermedicale.index');



///////////////////// laboratoir////////////////////////////////////////////////////////////////

 Route::get('/labo', [LaboratoirAnalyse::class, 'index']);

 Route::post('/labo', [LaboratoirAnalyse::class, 'enregistrer'])->name('enregistrer');

 Route::get('/labo', [LaboratoirAnalyse::class, 'afficher'])->name('afficher');

//////////////////////////service/////////////

Route::get('/service',function(){
   return view('service');
})->name('service');


///////////////////////////////////calender
Route::get('/ajouter_event', [FullCalenderController::class, 'create'])->name('ajouter_event');

Route::get('/full-calender', [FullCalenderController::class, 'index'])->name('calen');


Route::get('/user/{id}', [FullCalenderController::class, 'show']);

Route::post('/full-calender/action', [FullCalenderController::class, 'action'])->name('actionn');


//////////////////////////form pour l'insersion de rendez  /////////////////////////////////////////


Route::post('/ajouter_event', [FullCalenderController::class, 'store'])->name('event');



//////////////////////////////////affichage des tdv pris
Route::get('/rendezvous-pris', [FullCalenderController::class, 'rendezVousPris']);


Route::get('/appointments', [FullCalenderController::class, 'showAppointments'])->name('appointments');














/////////////////////////////////////ghani///////////////////////////////////////////////
Route::get('/radiopatient/{id}', function ($id) {
    $radioSansOui = Imageirie::where(function ($query) {
        $query->where('IRM', '!=', 'oui')
              ->where('Tomodensitométrie', '!=', 'oui')
              ->where('Échographie', '!=', 'oui')
              ->where('Médecine_nucléaire', '!=', 'oui')
              ->where('Radiologie_interventionnelle', '!=', 'oui');
    })->where('idpatient', $id)->get();

    return view('liste_radio_patient_valider')->with('radioSansOui', $radioSansOui);
})->middleware('auth:doctor')->name('radiopatient');


Route::get('/Laboratoir', function () {

    $nbrdemandeanalyse = DB::table('hematologies')->count();


    return view('Laboratoir')->with('nbrdemandeanalyse',$nbrdemandeanalyse);;

})->middleware(['web','auth:medicalanalysislaboratory'])->name('laboratoire');



Route::get('/imagerier', function () {



    $nbrPatients = DB::table('imageiries')
    ->select(DB::raw('count(distinct idpatient) as patient_count'))
    ->value('patient_count');


    // Compter les lignes contenant "oui" ou "non" dans les colonnes spécifiées
    $countOuiOrNon = Imageirie::where(function ($query) {
        $query->whereIn('IRM', ['oui', 'non'])
              ->whereIn('Tomodensitométrie', ['oui', 'non'])
              ->whereIn('Échographie', ['oui', 'non'])
              ->whereIn('Médecine_nucléaire', ['oui', 'non'])
              ->whereIn('Radiologie_interventionnelle', ['oui', 'non']);
    })->count();

    $countNotOui = Imageirie::where(function ($query) {
        $query->where('IRM', '!=', 'oui')
              ->where('Tomodensitométrie', '!=', 'oui')
              ->where('Échographie', '!=', 'oui')
              ->where('Médecine_nucléaire', '!=', 'oui')
              ->where('Radiologie_interventionnelle', '!=', 'oui');
    })->count();

    $nbrlisteimagerie = DB::table('imageiries')->count();

    $data = DB::table('imageiries')
              ->select(DB::raw('DATE(updated_at) as date'), DB::raw('count(*) as count'))
              ->where(function ($query) {
                  $query->where('IRM', '!=', 'oui')
                        ->Where('Tomodensitométrie', '!=', 'oui')
                        ->Where('Échographie', '!=', 'oui')
                        ->Where('Médecine_nucléaire', '!=', 'oui')
                        ->Where('Radiologie_interventionnelle', '!=', 'oui');
              })
              ->groupBy('date')
              ->get();

    // Passer les données à la vue


    // Passer les données à la vue
    return view('imagerier')->with('nbrlisteimagerie', $nbrlisteimagerie)
                            ->with('data', $data)
                            ->with('countNotOui', $countNotOui)
                            ->with('countOuiOrNon', $countOuiOrNon)
                            ->with('nbrPatients',  $nbrPatients);

})->middleware('auth:medicaldiagnosticimagingcenter')->name('imagerier');




Route::post('/rdvanalabmed',[redezvousanalabmedController::class,'anallabmed'])->name('rdvanalabmed');

Route::get('/analyselabmed', function (Request $request) {
    // Récupération des demandes d'examen pour les médecins

    $id = $request->input('id');
    // Récupération du paramètre 'name' de la requête
    $name = $request->input('name');

    // Faites ce que vous devez faire avec $name, par exemple, l'utiliser dans votre logique

    // Retourner la vue 'liste_analyse_medicale' avec les variables $reviewapplicationsfordoctors et $name
    return view('liste_analyse_medicale', compact('id','name'));
})->name('analyselabmed');


Route::get('/listeanalyselabadmin', function (Request $request) {
    $listeanalpat = DB::select('select * from hematologies');

    return view('lisste_ana_patient')->with('listeanalpat',$listeanalpat);
})->name('listeanalyselabadmin');




//les denade valider et non valiser analyse lab


Route::get('/calculanalyselab', [notificationanalyseController::class, 'calculanalyselab'])->name('calculanalyselab');

Route::get('/calculdemandevalideranal', [notificationanalyseController::class, 'calculdemandevalideranal'])->name('calculdemandevalideranal');

// les demandes valider imagerie



Route::get('/calculacentreimagerie', [notificationimageriemedicale::class, 'calculacentreimagerie'])->name('calculacentreimagerie');

Route::get('/calculdemandecentreimagerie', [notificationimageriemedicale::class, 'calculdemandecentreimagerie'])->name('calculdemandecentreimagerie');



Route::get('/analyses/{id}/edit', [redezvousanalabmedController::class, 'edit'])->name('analyses.edit');
Route::put('/analyses/{id}', [redezvousanalabmedController::class, 'update'])->name('analyses.update');

Route::get('/notification_formulaire_analyse_lab_medicale', function () {
    return view('notification_formulaire_analyse_lab_medicale');
})->name('notification_formulaire_analyse_lab_medicale');


// centre imagerie
Route::post('/rdvimgriemed',[rdvimgriemed::class,'centreimagerie'])->name('rdvimgriemed');

Route::get('/demanderadion', function (Request $request) {
    // Récupération des demandes d'examen pour les médecins

    $id = $request->input('id');
    // Récupération du paramètre 'name' de la requête
    $name = $request->input('name');

    // Faites ce que vous devez faire avec $name, par exemple, l'utiliser dans votre logique

    // Retourner la vue 'liste_analyse_medicale' avec les variables $reviewapplicationsfordoctors et $name
    return view('demande_radio', compact('id','name'));
})->name('demanderadion');

Route::get('/listeradio', function (Request $request) {
    $listeradion = DB::select('select * from imageiries');
    return view('lisste_radio_patient')->with('listeradion',$listeradion);
})->name('listeradio');



Route::get('/listeradioimage', function (Request $request) {
    $listeradion = DB::select('select * from imageiries');
    return view('listeradioimage')->with('listeradion',$listeradion);
})->name('listeradioimage');




Route::get('/radio/{id}/edit', [rdvimgriemed::class, 'edit'])->name('radio.edit');
Route::put('/radio/{id}', [rdvimgriemed::class, 'update'])->name('radio.update');

