<?php

namespace App\Http\Controllers;
use App\Models\user;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
 
use Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    
    public function authenticateUser(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

     
      

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin');
        }


        if (Auth::guard('doctor')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('doctor.dashboard');


        }

        if (Auth::guard('medicaldiagnosticimagingcenter')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('imagerier');
        }


        if (Auth::guard('medicalanalysislaboratory')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('laboratoire');
        }

        
       

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors(['message' => 'Les données de connexion sont incorrectes.']);
    }


    /**
     * Where to redirect users after login.
     *
     * //@var string
     */
   // protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    
     public function prender_rdv()
     {
         // Le code de votre méthode prender_rdv ici
         return view('gestion-rdv');
     }
     
    
     public function Logout(Request $request): RedirectResponse
     {
         Auth::logout();
      
         $request->session()->invalidate();
      
         $request->session()->regenerateToken();
      
         return Redirect('connexion');
     }              
}

 //if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {
    
  //  return redirect()->intended('/admin');
//}
//return back()->withInput($request->only('email', 'remember'));
