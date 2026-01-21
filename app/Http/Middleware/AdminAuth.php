<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class AdminAuth
{
    public function handle($request, Closure $next)
    {
        // Check if admin session exists
        if (!Session::has('userID')) {
            Session::flash('msg', 'Please login to continue.');
            Session::flash('msgcolor', 'red');
            return redirect('/admin'); // login page
        }

        return $next($request);
    }
}
