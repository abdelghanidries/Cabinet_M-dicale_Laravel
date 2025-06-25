<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Doctor;
use App\Models\ImagerieManager;
use App\Models\LaboratoryManager;
use Illuminate\Http\Request;


class RoleController extends Controller
{
   
    public function grantRole(Request $request)
    {
        // Vérifier si l'utilisateur existe dans la base de données
        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Mettre à jour le rôle de l'utilisateur
            $user->role = $request->role;

            // Sauvegarder les modifications
            $user->save();

            // Authentification de l'utilisateur avec le bon guard
            if (Auth::guard($request->role)->attempt(['email' => $request->email, 'password' => $request->password])) {
                // Redirection vers l'espace approprié en fonction du rôle
                if ($request->role === 'Doctor') {
                    return redirect()->route('doctor');
                } elseif ($request->role === 'Medical Diagnostic Imaging Manager') {
                    return redirect()->route('imagerie.index');
                } elseif ($request->role === 'Medical Analysis Laboratory Manager') {
                    return redirect()->route('labo.index');
                } else {
                    // Redirection par défaut (peut-être la page d'accueil)
                    return redirect()->route('home');
                }
            } else {
                // Si l'authentification échoue, redirigez l'utilisateur vers la page de connexion avec un message d'erreur
                return redirect()->route('connexion')->with('error', 'Email ou mot de passe incorrect.');
            }
        } else {
            // Si l'utilisateur n'existe pas, rediriger avec un message d'erreur
            return redirect()->route('connexion')->with('error', 'Cet utilisateur n\'existe pas.');
        }
    }}
