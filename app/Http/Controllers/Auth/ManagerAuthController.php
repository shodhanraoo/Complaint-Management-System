<?php

namespace App\Http\Controllers\Auth;

// app/Http/Controllers/Auth/ManagerAuthController.php

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.manager-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('manager')->attempt($credentials, $request->boolean('remember'))) {
            $manager = Auth::guard('manager')->user();

            if ($manager->status === 'inactive') {
                Auth::guard('manager')->logout();
                return back()->withErrors(['email' => 'This account has been deactivated.']);
            }

            $request->session()->regenerate();
            return redirect()->route('manager.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials. Please try again.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('manager')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('manager.login');
    }
}
