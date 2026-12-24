<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordRecoveryController extends Controller
{
    public function send(Request $request)
    {
        $request->validate(['email' => 'required|email|max:254']);
        $email = Str::lower($request->email);
        if (User::where('email', $email)->whereNotNull('password_set_at')->exists()) {
            Password::sendResetLink(['email' => $email]);
        }

        return back()->with('status', 'Si cette adresse correspond à un compte actif, un lien de réinitialisation sera envoyé.');
    }

    public function form(Request $request, string $token)
    {
        return view('auth.passwords.reset', ['token' => $token, 'email' => $request->string('email')->toString()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'token' => 'required|string', 'password' => 'required|string|min:12|confirmed']);
        $data['email'] = Str::lower($data['email']);
        $status = Password::reset($data, function (User $user, string $password) {
            $user->password = Hash::make($password);
            $user->password_set_at = now();
            $user->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Mot de passe modifié. Connectez-vous.')
            : back()->withErrors(['email' => 'Lien invalide ou expiré. Demandez un nouveau lien.']);
    }
}
