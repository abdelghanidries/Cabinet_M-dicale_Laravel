<?php

namespace App\Http\Controllers;
use App\Models\doctor;
use App\Models\Mdic;
use App\Models\Mal;
use App\Models\User;
use App\Models\ReviewDemand;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use DB;





class seeDetailsController extends Controller
{
    //
    public function showdoc(Request $request)
    {
        $name = $request->name;
        $dateofbirth = $request->dateofbirth;
        $email = $request->email;
        $role = $request->role;
        $speciality = $request->speciality;        
        $adress = $request->adress;
        $adressproofpic = $request->adressproofpic;
        $licensepic = $request->licensepic;
        $docorcenterpic = $request->docorcenterpic;
        return view('details')->with('name', $name)
        ->with('dateofbirth', $dateofbirth)
        ->with('email', $email)
        ->with('role', $role)
        ->with('speciality', $speciality)
        ->with('adress', $adress)
        ->with('adressproofpic', $adressproofpic)
        ->with('licensepic', $licensepic)
        ->with('docorcenterpic', $docorcenterpic);

    }
    public function show(Request $request)
    {
        $name = $request->name;
        $dateofbirth = $request->dateofbirth;
        $email = $request->email;
        $role = $request->role;
        $adress = $request->adress;
        $adressproofpic = $request->adressproofpic;
        $licensepic = $request->licensepic;
        $docorcenterpic = $request->docorcenterpic;
        return view('details')->with('name', $name)
        ->with('dateofbirth', $dateofbirth)
        ->with('email', $email)
        ->with('role', $role)
        ->with('adress', $adress)
        ->with('adressproofpic', $adressproofpic)
        ->with('licensepic', $licensepic)
        ->with('docorcenterpic', $docorcenterpic);

    }
    
    public function grantRole(Request $request){
        $requestData = $request->all();
        $email=$requestData['email'];
        $strpwd= DB::table('users')->where('email', '=', $email)->pluck('password');
        $requestData['password']=substr($strpwd,2,-2);
        if ($requestData["role"]=='Doctor'){
           // $doc = new doctor;
           session()->flash('message_medecin', 'Votre demande en tant que médecin a été envoyée avec succès !');
            doctor::create($requestData); 
            
        }
        elseif($requestData["role"]=='Medical Diagnostic Imaging Manager'){
            session()->flash('message_center', 'Votre demande pour le centre de diagnostic médical a été envoyée avec succès !');

            Mdic::create($requestData);
            
        }
        elseif($requestData["role"]=='Medical Anlysis Laboratory Manager'){
            session()->flash('message_laboratoir', 'Votre demande pour le laboratoire d\'analyse a été envoyée avec succès !');

            Mal::create($requestData);
            
        }

        User::where('email',$email)->delete();
        ReviewDemand::where('email',$email)->delete();

        session()->flash('message', 'Votre demande a été envoyée avec succès !');


        return redirect('admin');
        // else{
        //     Mal::create($requestData);
        //     return redirect('admin');

        // }




    }
    
    
}
