<?php

namespace App\Services;

use App\Mail\EmployeeInvitationMail;
use App\Models\Employe;
use App\Models\Organization;
use App\Models\StaffInvitation;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EmployeeInvitationService
{
    public function send(Employe $employee, string $email, User $actor): void
    {
        $email = Str::lower(trim($email));
        $token = Str::random(64);
        $expiresAt = now()->addHours(48);

        [$user, $organizationName] = DB::transaction(function () use (
            $employee,
            $email,
            $actor,
            $token,
            $expiresAt
        ): array {
            $employee = Employe::query()
                ->lockForUpdate()
                ->findOrFail($employee->id);
            if (
                $actor->role !== 'manager'
                || (int) $actor->organization_id !== (int) $employee->organization_id
            ) {
                throw new AuthorizationException;
            }
            $existingUser = User::withTrashed()
                ->where('employe_id', $employee->id)
                ->first();

            if ($existingUser?->trashed()) {
                throw ValidationException::withMessages([
                    'email' => 'This employee account has been deactivated and cannot be reinvited.',
                ]);
            }

            if ($existingUser !== null && $existingUser->password_set_at !== null) {
                throw ValidationException::withMessages([
                    'email' => 'This employee already has an active account.',
                ]);
            }
            if (
                $existingUser !== null
                && (
                    $existingUser->role !== 'technicien'
                    || (int) $existingUser->organization_id !== (int) $employee->organization_id
                )
            ) {
                throw ValidationException::withMessages([
                    'email' => 'This employee is linked to an incompatible account.',
                ]);
            }

            if (User::withTrashed()
                ->where('email', $email)
                ->when($existingUser !== null, fn ($query) => $query->where('id', '!=', $existingUser->id))
                ->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'This email address is already associated with another account.',
                ]);
            }

            $user = $existingUser ?? new User;
            if ($existingUser === null) {
                $user->username = $this->uniqueUsername($email);
                $user->password = Hash::make(Str::random(64));
                $user->role = 'technicien';
                $user->employe()->associate($employee);
                $user->organization()->associate($actor->organization);
            }
            $user->email = $email;
            $user->email_verified_at = null;
            $user->password_set_at = null;
            $user->save();

            StaffInvitation::query()
                ->where('employee_id', $employee->id)
                ->whereNull('accepted_at')
                ->where('expires_at', '>', now())
                ->update(['expires_at' => now()]);

            StaffInvitation::create([
                'organization_id' => $employee->organization_id,
                'employee_id' => $employee->id,
                'user_id' => $user->id,
                'invited_by_user_id' => $actor->id,
                'token_hash' => hash('sha256', $token),
                'expires_at' => $expiresAt,
            ]);

            $organization = Organization::query()->findOrFail($employee->organization_id);

            return [$user, $organization->name];
        });

        Mail::to($email)->send(new EmployeeInvitationMail(
            employeeName: $employee->nom,
            organizationName: $organizationName,
            username: $user->username,
            acceptanceUrl: route('staff-invitations.show', ['token' => $token]),
            expiresAt: $expiresAt->format('d/m/Y H:i')
        ));
    }

    private function uniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@')) ?: 'technicien';

        do {
            $username = $base.'-'.Str::lower(Str::random(8));
        } while (User::withTrashed()->where('username', $username)->exists());

        return $username;
    }
}
