<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser le cache des permissions/roles
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Créer ou récupérer l'utilisateur admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@gestion-scolarite.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );

        // S'assurer que le rôle Admin existe et possède toutes les permissions
        $allPermissions = Permission::all();
        if ($allPermissions->isEmpty()) {
            // Rien à faire si aucune permission n'existe encore
        }

        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        if ($allPermissions->isNotEmpty()) {
            $adminRole->syncPermissions($allPermissions);
        }

        // Attribuer le rôle Admin à l'utilisateur
        $admin->assignRole($adminRole);

        // Attribuer toutes les permissions directement à l'utilisateur (double filet de sécurité)
        if ($allPermissions->isNotEmpty()) {
            $admin->syncPermissions($allPermissions);
        }

        // Attribuer tous les rôles existants à l'utilisateur admin pour tests d'accès
        $allRoles = Role::all();
        if ($allRoles->isNotEmpty()) {
            $admin->syncRoles($allRoles);
        }
    }
}
