<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StakeholderMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $user = Auth::guard('web')->user();
        
        if (!$user->hasRole('stakeholder')) {
            return redirect()->route('home')->with('error', 'You do not have access to this page.');
        }

        return $next($request);
    }
}
