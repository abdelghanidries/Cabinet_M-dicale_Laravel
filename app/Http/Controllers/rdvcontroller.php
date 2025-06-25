<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class rdvcontroller extends Controller
{
     public function index()
{
    return view('rendez_vous/rdv',['rendez_vous'=>rendez::all()]);
}

/**
 * Show the form for creating a new resource.
 */



/**
 * Store a newly created resource in storage.
 */
public function store(Request $request)
{
  $request ->validate(['rendez-nom' => 'required',

  'rendez_num' =>'required',
  'rendez-motif' => 'required',
  'rendez-date' => 'required',
  'rendez-heure' => 'required']
  

);
   $rendez = new rendez();
  $rendez->  nom  = strip_tags( $request->input('rendez-nom'));
 
  $rendez->rendez_num =  strip_tags($request->input('rendez_num'));
  $rendez->motif =  strip_tags($request->input('rendez-motif'));
  $rendez->date = strip_tags( $request->input('rendez-date'));
  $rendez->heure =  strip_tags($request->input('rendez-heure'));
 

  $rendez ->save();

  return redirect()->route('rendez_vous.index')->with('success','votre rdv a ete bien ajouter');







}

/**
 * Display the specified resource.
 */
/*public function show($rendez)
{
    return view('rendez_vous.index',['rendez_vous'=>rendez::all()]);
}*/

/**
 * Show the form for editing the specified resource.
 */
public function edit($rendez)
{
    return view('rendez_vous.edit',['rendez_vous'=>  rendez::findOrFail($rendez)]);
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, $rendez)
{$request ->validate(['rendez-nom' => 'required',
   
    'rendez_num' =>'required',
    'rendez-motif' => 'required',
    'rendez-date' => 'required',
    'rendez-heure' => 'required',
]
  );
  $to_update = rendez::findOrFail($rendez);

  $to_update->  nom  = strip_tags( $request->input('rendez-nom'));
  
  $to_update->rendez_num =  strip_tags($request->input('rendez_num'));
  $to_update->motif =  strip_tags($request->input('rendez-motif'));
  $to_update->date = strip_tags( $request->input('rendez-date'));
  $to_update->heure =  strip_tags($request->input('rendez-heure'));
  

  $to_update->save();

  return redirect()->route('rendez_vous.index',$rendez);

}

/**
 * Remove the specified resource from storage.
 */
public function destroy($rendez)
{
    $to_delete = rendez::findOrFail($rendez);
    $to_delete->delete();

    return redirect()->route('rendez_vous.index', $rendez);
}
}


