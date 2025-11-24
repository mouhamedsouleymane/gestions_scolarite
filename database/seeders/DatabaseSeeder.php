<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AnneeAcademiqueSeeder::class,
            FiliereSeeder::class,
            NiveauSeeder::class,
            SemestreSeeder::class,
            MatiereSeeder::class,
            EnseignantSeeder::class,
            InscriptionSeeder::class,
            EtudiantSeeder::class,
            NoteSeeder::class,
            PaiementSeeder::class,
            BulletinSeeder::class,
            AlerteSeeder::class,
            StageSeeder::class,
            RolesAndPermissionsSeeder::class, // Ajout du seeder de rôles
        ]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gestion-scolarite.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password')
            ]
        );
        
        // Assign the 'Administrateur' role
        $adminRole = Role::where('name', 'Administrateur')->first();
        if ($adminUser && $adminRole) {
            $adminUser->assignRole($adminRole);
        }
    }
}
