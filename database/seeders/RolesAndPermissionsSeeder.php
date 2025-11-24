<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        $permissions = [
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
            
            // User permissions
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',

            // Inscription
            'inscription-list',
            'inscription-create',
            'inscription-edit',
            'inscription-delete',

            // Paiements
            'paiement-list',
            'paiement-create',
            'paiement-edit',

            // Notes
            'note-list',
            'note-create',
            'note-edit',

            // Emploi du temps
            'emploi-du-temps-list',
            'emploi-du-temps-create',
            'emploi-du-temps-edit',
            'emploi-du-temps-delete',
            
            // Salles
            'salle-list',
            'salle-create',
            'salle-edit',
            'salle-delete',

            // Rapports
            'rapport-list',

            // Cahier de texte
            'cahier-de-texte-list',
            'cahier-de-texte-create',
            'cahier-de-texte-edit',
            'cahier-de-texte-delete',
            
            // Portail Etudiant / Parent
            'etudiant-portail-access',
            'parent-portail-access',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // create roles and assign existing permissions

        $roleAdmin = Role::firstOrCreate(['name' => 'Administrateur', 'guard_name' => 'web']);
        // Assign all permissions to admin
        $roleAdmin->givePermissionTo(Permission::all());

        $roleSecretaire = Role::firstOrCreate(['name' => 'Secretaire', 'guard_name' => 'web']);
        $roleSecretaire->givePermissionTo([
            'user-list',
            'user-create',
            'user-edit',
            'inscription-list',
            'inscription-create',
            'inscription-edit',
            'emploi-du-temps-list',
            'emploi-du-temps-create',
            'emploi-du-temps-edit',
            'salle-list',
            'salle-create',
            'salle-edit',
        ]);

        $roleComptable = Role::firstOrCreate(['name' => 'Comptable', 'guard_name' => 'web']);
        $roleComptable->givePermissionTo([
            'paiement-list',
            'paiement-create',
            'paiement-edit',
            'rapport-list',
        ]);

        $roleEnseignant = Role::firstOrCreate(['name' => 'Enseignant', 'guard_name' => 'web']);
        $roleEnseignant->givePermissionTo([
            'note-list',
            'note-create',
            'note-edit',
            'emploi-du-temps-list',
            'cahier-de-texte-list',
            'cahier-de-texte-create',
            'cahier-de-texte-edit',
            'cahier-de-texte-delete',
        ]);

        $roleEtudiant = Role::firstOrCreate(['name' => 'Etudiant', 'guard_name' => 'web']);
        $roleEtudiant->givePermissionTo([
            'etudiant-portail-access',
            'emploi-du-temps-list',
            'cahier-de-texte-list',
        ]);

        $roleParent = Role::firstOrCreate(['name' => 'Parent', 'guard_name' => 'web']);
        $roleParent->givePermissionTo([
            'parent-portail-access',
        ]);
    }
}
