<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class signupnewusers extends Controller
{
    //
    public function signup(Request $request){
        \Log::info(json_encode($request->all()));
        $user = new User;

        $user->name =$request['nom'];
        $user->surname=$request['prenom'];
        $user->birthday=$request['dateNaissance'];
        $user->email=$request['email'];
        $user->password=Hash::make($request['password']);
        //$name= $request->input('nom');
        //$surname= $request->input('prenom');
        //$birthday= $request->input('dateNaissance');
        //$email= $request->input('email');
        //$password=$request->input('password');
        $user->save();
        //$userinserted= signuserup::insert(['name'=>$name,'surname'=>$surname,'birthday'=>$birthday,'email'=>$email,'password'=>$password]);
        
         return  view('connexion');
       

    }
}
