<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


use Illuminate\Support\Facades\DB;

class IfAdmin
{
    public function handle($request, Closure $next)
    {
       
        if (Auth::guard('admin')->check()) {
            return $next($request);
        } elseif (Auth::guard('web')->check() && $this->isAdmin(Auth::guard('web')->user()->email, $request->input('password'))) {
            return $next($request);
        }

        return redirect()->route('connexion');
    }

    private function isAdmin($email, $password)
    {
        $admin = DB::table('admins')->where('email', $email)->first();
        return !is_null($admin) && password_verify($password, $admin->password);
    }
}
