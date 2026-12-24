<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\StaffInvitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StaffInvitationController extends Controller
{
    public function show(string $token): View
    {
        $invitation = $this->findInvitation($token);
        $user = User::query()
            ->where('organization_id', $invitation->organization_id)
            ->whereKey($invitation->user_id)
            ->firstOrFail();
        $organization = Organization::query()->findOrFail($invitation->organization_id);

        return view('auth.accept-staff-invitation', compact('invitation', 'user', 'organization'));
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        $user = DB::transaction(function () use ($token, $validated): User {
            $invitation = $this->findInvitation($token, lock: true);
            $user = User::query()
                ->where('organization_id', $invitation->organization_id)
                ->whereKey($invitation->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($user->password_set_at !== null) {
                abort(410, 'This invitation has already been used.');
            }

            $user->password = Hash::make($validated['password']);
            $user->password_set_at = now();
            $user->email_verified_at = now();
            $user->save();

            $invitation->accepted_at = now();
            $invitation->save();

            return $user;
        });

        return redirect()->route('login')
            ->with('success', 'Compte activé. Connectez-vous avec le nom d’utilisateur '.$user->username.'.')
            ->with('username', $user->username);
    }

    private function findInvitation(string $token, bool $lock = false): StaffInvitation
    {
        $query = StaffInvitation::query()
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now());

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first() ?? abort(410, 'This invitation is invalid or has expired.');
    }
}
