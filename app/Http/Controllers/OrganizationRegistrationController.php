<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class OrganizationRegistrationController extends Controller
{
    public function create(): View
    {
        return view('auth.register-organization');
    }

    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->email)) {
            $request->merge(['email' => Str::lower($request->email)]);
        }
        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:254', 'unique:users,email'],
            'organization_name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:32', 'unique:users,username'],
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $organization = Organization::create([
                'name' => $validated['organization_name'],
                'slug' => Str::slug($validated['organization_name']).'-'.Str::lower(Str::random(6)),
            ]);

            $user = new User;
            $user->username = $validated['username'];
            $user->email = isset($validated['email']) ? Str::lower($validated['email']) : null;
            $user->password = Hash::make($validated['password']);
            $user->password_set_at = now();
            $user->role = 'manager';
            $user->organization()->associate($organization);
            $user->save();

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
