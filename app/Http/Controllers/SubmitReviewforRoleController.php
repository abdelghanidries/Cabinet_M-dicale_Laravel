<?php

namespace App\Http\Controllers;
use App\Models\ReviewDemand;
use Illuminate\Http\Request;

class SubmitReviewforRoleController extends Controller
{
    
    public function submit(Request $request){
        $requestData = $request->all();
    
        $fileName1 = time(). '.' . $request->file('adressproofpic')->getClientOriginalExtension();
        $fileName2 = time(). '.' . $request->file('licensepic')->getClientOriginalExtension();
        $fileName3 = time(). '.' . $request->file('docorcenterpic')->getClientOriginalExtension();
        
        $path1 = $request->file('adressproofpic')->storeAs('images', $fileName1, 'public');
        $path2 = $request->file('licensepic')->storeAs('images', $fileName2, 'public');
        $path3 = $request->file('docorcenterpic')->storeAs('images', $fileName3, 'public');
            
        $requestData["adressproofpic"] = '/storage/' . $path1;
        $requestData["licensepic"] = '/storage/' . $path2;
        $requestData["docorcenterpic"] = '/storage/' . $path3;
        
        ReviewDemand::create($requestData);



        
        return redirect('/');
    }
    
    
}
