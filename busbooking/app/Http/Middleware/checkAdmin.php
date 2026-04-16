<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth ;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class checkAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()){
        return redirect('/')->with('error','Accès réfusé , vous devez etre admin');
    }
    if (Auth::user()->role!=='admin'){
        abort(403,'accès refusé');
    }
    return $next($request);
}
    }

