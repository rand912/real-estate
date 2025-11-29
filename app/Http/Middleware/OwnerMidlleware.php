<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OwnerMidlleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
          if(!auth()->check()){
            return redirect('login');
        }

        $user = User::getUser();

        if(!$user->isOwner()){
            auth()->logout();
            return redirect('login');
        }
        
        return $next($request);
    }
}
