<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;

class CheckUserPassword
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('delete')) {

            if (Hash::check($request->pass, Auth::user()->getAuthPassword())) {
                return $next($request);
            } else {
                return Redirect::back()->with('is_delete', 0);
            }
        } else {
            return $next($request);
        }
    }
}
