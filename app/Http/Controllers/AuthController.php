<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private function invited(Request $request): bool
    {
        return config('demo.hosted') && $request->server('AZUR_INVITED') === '1';
    }

    public function enterDemo(Request $request)
    {
        abort_unless($this->invited($request), 403);
        $role = $request->validate(['role' => 'required|string|in:manager,salma'])['role'];
        $user = User::where('username', 'demo.'.$role)
            ->where('role', $role === 'manager' ? 'manager' : 'technicien')
            ->whereHas('organization', fn ($query) => $query->where('slug', 'azur-demo'))
            ->firstOrFail();
        $request->session()->invalidate();
        Auth::login($user);
        $request->session()->regenerateToken();

        return redirect()->route('dashboard');
    }

    public function showLoginForm(Request $request)
    {
        if ($this->invited($request)) {
            return view('auth.visit');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['username' => 'Identifiants invalides.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
