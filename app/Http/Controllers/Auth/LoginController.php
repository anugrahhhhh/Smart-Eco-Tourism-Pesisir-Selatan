<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showAdminLoginForm()
    {
        return view('auth.admin-login');
    }

    public function showStakeholderLoginForm()
    {
        return view('auth.stakeholder-login');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (Auth::attempt($this->credentials($request), $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::guard('web')->user();
            if ($user && $user->hasRole('admin') && count($user->roles) === 1) {
                Auth::guard('web')->logout();
                return back()->withErrors([
                    'email' => 'Admin accounts must use the admin login page.',
                ]);
            }

            if ($user && $user->hasRole('stakeholder') && count($user->roles) === 1) {
                Auth::guard('web')->logout();
                return back()->withErrors([
                    'email' => 'Stakeholder accounts must use the stakeholder login page.',
                ]);
            }

            return redirect()->intended($this->redirectPath());
        }

        return $this->sendFailedLoginResponse($request);
    }

    public function adminLogin(Request $request)
    {
        $this->validateLogin($request);

        if (Auth::guard('admin')->attempt($this->credentials($request), $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::guard('admin')->user();
            if ($user && !$user->hasRole('admin')) {
                Auth::guard('admin')->logout();
                return back()->withErrors([
                    'email' => 'Only admin accounts can access this page.',
                ]);
            }

            return redirect()->intended('/admin/dashboard');
        }

        return $this->sendFailedLoginResponse($request);
    }

    public function stakeholderLogin(Request $request)
    {
        $this->validateLogin($request);

        if (Auth::guard('web')->attempt($this->credentials($request), $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::guard('web')->user();
            if ($user && !$user->hasRole('stakeholder')) {
                Auth::guard('web')->logout();
                return back()->withErrors([
                    'email' => 'Only stakeholder accounts can access this page.',
                ]);
            }

            return redirect()->intended('/stakeholder/dashboard');
        }

        return $this->sendFailedLoginResponse($request);
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
