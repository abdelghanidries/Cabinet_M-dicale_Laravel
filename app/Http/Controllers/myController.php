<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\rendezs;
use Illuminate\Contracts\Auth\Authenticatable;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class myController extends Controller
{
    public function index()
  {
    return view('/gestion-rdv',['rendez_vous'=>rendezs::all()]);
  }
public function store(Request $request)
{

  $request ->validate(['nom' => 'required',

  'rendez_num' =>'required',
  'motif' => 'required',
  'date' => 'required',
  'heure' => 'required']
  

);
   $rendezs = new rendezs();
  $rendezs->  nom  = strip_tags( $request->input('nom'));
 
  $rendezs->rendez_num =  strip_tags($request->input('rendez_num'));
  $rendezs->motif =  strip_tags($request->input('motif'));
  $rendezs->date = strip_tags( $request->input('date'));
  $rendezs->heure =  strip_tags($request->input('heure'));
   

 

  $rendezs ->save();

  return redirect()->route('gestion-rdv')->with('success','votre rdv a  bien ete ajouter');







}
public function edit($rendezs)
{
    return view('rendez_vous.edit',['rendez_vous'=>  rendez::findOrFail($rendezs)]);
}
public function update(Request $request, $rendezs)
{$request ->validate(['nom' => 'required',
   
    'rendez_num' =>'required',
    'motif' => 'required',
    'date' => 'required',
    'heure' => 'required',
]
  );
  $to_update = rendezs::findOrFail($rendezs);

  $to_update->  nom  = strip_tags( $request->input('nom'));
  
  $to_update->rendez_num =  strip_tags($request->input('num'));
  $to_update->motif =  strip_tags($request->input('motif'));
  $to_update->date = strip_tags( $request->input('date'));
  $to_update->heure =  strip_tags($request->input('heure'));
  

  $to_update->save();

  return redirect()->route('/gestion-rdv',$rendezs);

}
public function show()
{
    $rdv= new rendezs();
    $users = User::all();
    $id=Auth()->user()->id;
    $rdv = DB::select("SELECT * FROM rendezs WHERE id = ?", [$id]);
    return back()->with('users',$users)
    ->with('rendez_vous',$rdv);
}

public function destroy($id)
{
    $to_delete = rendezs::findOrFail($id);
    $to_delete->delete();

    return redirect()->route('gestion-rdv')->with('success', 'Rendez-vous annulé avec succès');
}

}
