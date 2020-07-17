<?php

namespace App\Http\Middleware;

use Auth;
use Closure;

class admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            if(Auth::user()->is_admin == 1){
                return $next($request);
            }else{
                return redirect("home")->with("message","Você não tem permissão para acessar esta página.");
            }
        }else{
            return redirect("login");
        }
    }
}
