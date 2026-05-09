<?php

namespace App\Http\Middleware;

// app/Http/Middleware/AuthenticateManager.php
// Protects routes that require a logged-in manager or co-manager.

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateManager
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::guard('manager')->check()) {
            return redirect()->route('manager.login')
                ->withErrors(['auth' => 'Please login to access this page.']);
        }

        return $next($request);
    }
}
