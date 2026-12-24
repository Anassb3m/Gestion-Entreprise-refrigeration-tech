<?php

namespace Database\Seeders;

use App\Models\Employe;
use App\Models\Organization;
use App\Models\User;
use App\Support\CurrentOrganization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo users must not be seeded in production.');
        }

        $employes = Employe::all();
        $organization = Organization::findOrFail(app(CurrentOrganization::class)->id());

        // Create a manager
        $manager = new User([
            'username' => 'admin',
            'password' => Hash::make((string) (config('demo.seed_password') ?: \Illuminate\Support\Str::random(48))),
            'role' => 'manager',
        ]);
        $manager->password_set_at = now();
        $manager->organization()->associate($organization);
        $manager->save();

        // Create techniciens
        foreach ($employes as $i => $employe) {
            $technician = new User([
                'username' => 'tech'.($i + 1),
                'password' => Hash::make((string) (config('demo.seed_password') ?: \Illuminate\Support\Str::random(48))),
                'role' => 'technicien',
                'employe_id' => $employe->id,
            ]);
            $technician->password_set_at = now();
            $technician->organization()->associate($organization);
            $technician->save();
        }
    }
}
