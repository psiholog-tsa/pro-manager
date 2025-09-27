<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CabinetSeeder extends Seeder
{
    /**
     * Ruleaza seed-ul pentru cabinete, utilizatori și roluri.
     */
    public function run(): void
    {
        // 1. Creează un cabinet de test
        $cabinet = \DB::table('cabinets')->insertGetId([
            'name' => 'Cabinet Psihologie Test',
            'status' => 'active',
            'issuer_name' => 'Dr. Maria Popescu - Psiholog',
            'issuer_address' => 'Strada Mihai Viteazu, Nr. 10, București, România',
            'issuer_email' => 'contact@cabinet-psihologie.ro',
            'issuer_phone' => '021.123.4567',
            'issuer_tax_id' => 'RO12345678',
            'issuer_reg_code' => 'J40/1234/2023',
            'issuer_iban' => 'RO49BTRL1234567890123456',
            'issuer_bank' => 'Banca Transilvania',
            'default_aviz_series' => 'PMO',
            'default_stamp_series' => 'A 2024',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Cabinet creat cu ID: {$cabinet}");

        // 2. Asigură-te că rolurile există
        $roles = [
            'SuperAdmin' => ['all'],
            'Owner' => [
                'cabinet.manage', 'users.manage', 'billing.manage', 'integrations.manage', 'registers.manage',
                'reports.generate_all', 'documents.issue',
                'patients.view', 'patients.create', 'patients.update_own', 'appointments.manage_own',
                'tests.run', 'tests.view_own', 'tests.interpret', 'reports.generate_own'
            ],
            'Psiholog' => [
                'patients.view', 'patients.create', 'patients.update_own', 'appointments.manage_own',
                'tests.run', 'tests.view_own', 'tests.interpret', 'reports.generate_own',
                'documents.issue',
            ],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            
            if ($roleName === 'SuperAdmin' && in_array('all', $perms)) {
                $role->syncPermissions(Permission::all());
            } else {
                $role->syncPermissions($perms);
            }
        }

        // 3. Creează utilizatori pentru fiecare rol
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@proiect.ro',
                'password' => \Hash::make('password'),
                'cabinet_id' => null, // SuperAdmin nu are cabinet
                'role' => 'SuperAdmin'
            ],
            [
                'name' => 'Owner Cabinet',
                'email' => 'owner@cabinet.ro',
                'password' => \Hash::make('password'),
                'cabinet_id' => $cabinet,
                'role' => 'Owner'
            ],
            [
                'name' => 'Psiholog Cabinet',
                'email' => 'psiholog@cabinet.ro',
                'password' => \Hash::make('password'),
                'cabinet_id' => $cabinet,
                'role' => 'Psiholog'
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);
            
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
            
            $user->assignRole($role);
            
            $this->command->info("Utilizator creat: {$user->email} cu rolul {$role}");
        }

        $this->command->info('Seeder Cabinet completat cu succes!');
        $this->command->info('Credențiale de test:');
        $this->command->info('- SuperAdmin: superadmin@proiect.ro / password');
        $this->command->info('- Owner: owner@cabinet.ro / password');
        $this->command->info('- Psiholog: psiholog@cabinet.ro / password');
    }
}
