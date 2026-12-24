<?php

namespace App\Http\Controllers;

use App\Support\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $demoUsers = [
            [
                'label' => 'Head of IT',
                'name' => 'Ridho',
                'employee_id' => 'ST-IT-2026',
                'email' => 'head.it@seatrium.co.id',
            ],
            [
                'label' => 'Senior OT & Network Engineer',
                'name' => 'Hasbi',
                'employee_id' => 'ST-ENG-104',
                'email' => 'engineer@seatrium.co.id',
            ],
            [
                'label' => 'VP / GM Yard',
                'name' => 'Abiel',
                'employee_id' => 'ST-EXEC-01',
                'email' => 'vp.yard@seatrium.co.id',
            ],
            [
                'label' => 'EVP Cyber IT & OT',
                'name' => 'Dimas',
                'employee_id' => 'ST-HQ-001',
                'email' => 'evp.cyber@seatrium.co.id',
            ],
        ];

        return view('auth.login', compact('demoUsers'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            AuditTrail::log('LOGIN', 'Authentication', Auth::user()->employee_id, 'Login ke sistem');

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        AuditTrail::log('LOGIN', 'Authentication', Auth::user()?->employee_id, 'Logout dari sistem');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
