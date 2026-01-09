<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Enseignant;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AssignEnseignantRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roleEnseignant = Role::firstOrCreate(['name' => 'Enseignant', 'guard_name' => 'web']);
        
        $enseignants = Enseignant::all();
        
        foreach ($enseignants as $enseignant) {
            $user = User::firstOrCreate(
                ['email' => $enseignant->email],
                [
                    'name' => $enseignant->prenom . ' ' . $enseignant->nom,
                    'password' => Hash::make('password')
                ]
            );
            
            if (!$user->hasRole('Enseignant')) {
                $user->assignRole('Enseignant');
            }
        }
    }
}
