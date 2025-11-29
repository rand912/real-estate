<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;
class ManagerMiddleware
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

        if(!$user->isManager()){
            auth()->logout();
            return redirect('login');
        }
        
        return $next($request);
    }
}
