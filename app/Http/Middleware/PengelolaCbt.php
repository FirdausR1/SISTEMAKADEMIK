<?php

namespace App\Http\Middleware;

use Closure;

class PengelolaCbt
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
        $role = $request->user()->role ?? '';
        if ($role != 'Guru' && $role != 'Admin' && $role != 'Operator' && $role != 'Kepala Sekolah') {
            return redirect('/');
        }
        return $next($request);
    }
}
