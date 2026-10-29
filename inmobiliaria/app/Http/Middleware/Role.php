<?php
namespace App\Http\Middleware;
use Closure;
use Auth;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $role = 'administrador')
        {
            // Evaluar si el usuario está identificado
            if(!auth()->check()) abort(403);
            $roles = explode('-', $role);
            if($request->user()->has_role($role))
            {
                return $next($request);
            }
            else
            {
                abort(403);
            }
            // Evaluar si el usuario tiene un determinado rol
        }
}
