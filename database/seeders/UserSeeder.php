<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employe;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $employes = Employe::all();
        // Create a manager
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'manager',
            'employe_id' => $employes->first()->id ?? null,
        ]);
        // Create techniciens
        foreach ($employes as $i => $employe) {
            User::create([
                'username' => 'tech' . ($i+1),
                'password' => Hash::make('tech123'),
                'role' => 'technicien',
                'employe_id' => $employe->id,
            ]);
        }
    }
}
