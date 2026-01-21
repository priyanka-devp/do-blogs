<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectToLowercase
{
    public function handle($request, Closure $next) {
        $path = $request->path();
        $pathLowercase = strtolower($path); // convert to lowercase
    
        if ($path !== $pathLowercase) {
          // redirect if lowercased path differs from original path
          return redirect($pathLowercase);
        }
    
        return $next($request);
    }
}
