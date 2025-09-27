<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User; // Presupunem ca modelul User este in App\Models\User

class PermissionSeeder extends Seeder
{
    /**
     * Ruleaza seed-ul de permisiuni si roluri.
     * Este idempotent: nu recreeaza permisiuni/roluri daca exista.
     */
    public function run(): void
    {
        // 1. Asigură-te că începem cu tabele curate și permisiuni uncached
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Definirea Permisiunilor (Permissions)
        $permissions = [
            // Permisiuni Clinice
            'patients.view',
            'patients.create',
            'patients.update_own',
            'appointments.manage_own',
            'tests.run',
            'tests.view_own',
            'tests.interpret',
            'reports.generate_own',

            // Permisiuni de Administrare Cabinet (Owner)
            'cabinet.manage',       // Gestiunea setărilor cabinetului
            'users.manage',         // Gestiunea utilizatorilor cabinetului
            'billing.manage',       // Gestiunea plăților si abonamentului
            'integrations.manage',  // Gestiunea integrărilor (ex: Stripe, SPV ANAF)
            'registers.manage',     // Gestiunea registrelor
            'reports.generate_all', // Poate genera toate rapoartele cabinetului
            'documents.issue',      // Permisiune generală de emitere documente/avize
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }
        $this->command->info('Permisiuni create/verificate.');


        // 3. Definirea Rolurilor (Roles) și Atribuirea Permisiunilor [cite: 33, 34, 35]
        $roles = [
            // SuperAdmin primeste toate permisiunile
            'SuperAdmin' => ['all'],
            // Permisiuni Owner [cite: 34, 33]
            'Owner' => [
                'cabinet.manage', 'users.manage', 'billing.manage', 'integrations.manage', 'registers.manage',
                'reports.generate_all', 'documents.issue',
                'patients.view', 'patients.create', 'patients.update_own', 'appointments.manage_own',
                'tests.run', 'tests.view_own', 'tests.interpret', 'reports.generate_own'
            ],
            // Permisiuni Psiholog [cite: 33]
            'Psiholog' => [
                'patients.view', 'patients.create', 'patients.update_own', 'appointments.manage_own',
                'tests.run', 'tests.view_own', 'tests.interpret', 'reports.generate_own',
                'documents.issue', // Psihologul poate emite avize
            ],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            if ($roleName === 'SuperAdmin' && in_array('all', $perms)) {
                // Atribuie toate permisiunile SuperAdmin-ului
                $role->syncPermissions(Permission::all());
            } else {
                // Atribuie permisiunile specifice rolului
                $role->syncPermissions($perms);
            }
        }
        $this->command->info('Roluri create/verificate si permisiuni sincronizate.');

        // 4. Crează un utilizator SuperAdmin de test
        // NOTĂ: Dacă ai rulat deja un seeder care a creat utilizatorul "test@exemplu.com",
        // poți atribui rolul acelui utilizator existent. Aici cream unul nou.
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@proiect.ro'],
            [
                'name' => 'Super Admin',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );
        $superAdmin->assignRole('SuperAdmin');
        $this->command->info('Utilizator SuperAdmin de test creat si atribuit rolul.');
    }
}
