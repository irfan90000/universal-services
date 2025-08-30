<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HandleInertiaRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        Inertia::share('flash', $request->session()->get('success'));

        Inertia::share('is_delete', $request->session()->get('is_delete'));
        Inertia::share('is_disable', $request->session()->get('is_disable'));

        return $next($request);
    }
}
