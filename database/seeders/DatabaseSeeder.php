<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            RolesAndPermissionsSeeder::class, // Ajout du seeder de rôles
            FiliereSeeder::class,
            NiveauSeeder::class,
            SemestreSeeder::class,
            MatiereSeeder::class,
            EnseignantSeeder::class,
        ]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gestion-scolarite.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password')
            ]
        );

        // Assign all roles and permissions to admin
        $allRoles = Role::all();
        $allPermissions = Permission::all();

        if ($adminUser) {
            if ($allRoles->isNotEmpty()) {
                $adminUser->syncRoles($allRoles);
            }
            if ($allPermissions->isNotEmpty()) {
                $adminUser->syncPermissions($allPermissions);
            }
        }
    }
}