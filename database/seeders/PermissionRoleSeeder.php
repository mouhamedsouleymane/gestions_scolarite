<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Définition des permissions granulaires
        $permissions = [
            // Paiements
            'paiements.view', 'paiements.manage',
            // Inscriptions
            'inscriptions.view', 'inscriptions.manage',
            // Notes
            'notes.view', 'notes.manage', 'notes.view_own',
            // Emplois du temps
            'emplois.view', 'emplois.manage', 'emplois.view_own',
            // Salles
            'salles.view', 'salles.manage',
            // Rapports
            'rapports.view', 'rapports.manage',
            // Cahier de texte / documents
            'cahier.view', 'cahier.manage', 'documents.manage',
            // Accès parents/élèves
            'paiements.view_own', 'paiements.view_child', 'notes.view_child', 'emplois.view_child',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Création des rôles
        $roles = [
            'Admin' => $permissions, // Admin: tout
            'Comptable' => ['paiements.view', 'paiements.manage', 'rapports.view'],
            'Secretaire' => ['inscriptions.view', 'inscriptions.manage', 'emplois.view', 'emplois.manage', 'rapports.view'],
            'Enseignant' => ['notes.manage', 'emplois.view', 'cahier.manage', 'documents.manage'],
            'Etudiant' => ['notes.view_own', 'emplois.view_own', 'paiements.view_own', 'cahier.view'],
            'Parent' => ['notes.view_child', 'paiements.view_child', 'emplois.view_child'],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }

        // Optionnel: attribuer le rôle Admin au premier utilisateur
        $firstUser = User::query()->orderBy('id')->first();
        if ($firstUser) {
            $firstUser->assignRole('Admin');
        }
    }
}
