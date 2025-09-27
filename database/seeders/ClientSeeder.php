<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Clients\Models\Client;
use App\Models\User;

class ClientSeeder extends Seeder
{
    /**
     * Ruleaza seed-ul pentru clienți de test.
     */
    public function run(): void
    {
        // Găsește utilizatorii Owner și Psiholog
        $owner = User::where('email', 'owner@cabinet.ro')->first();
        $psiholog = User::where('email', 'psiholog@cabinet.ro')->first();
        
        if (!$owner || !$psiholog) {
            $this->command->error('Utilizatorii Owner sau Psiholog nu au fost găsiți. Rulează mai întâi CabinetSeeder.');
            return;
        }

        $clients = [
            [
                'cabinet_id' => $owner->cabinet_id,
                'first_name' => 'Maria',
                'last_name' => 'Popescu',
                'cnp' => '2901234567890',
                'birth_date' => '1990-01-23',
                'id_series' => 'AB',
                'id_number' => '123456',
                'phone' => '0712345678',
                'email' => 'maria.popescu@email.com',
                'street' => 'Strada Mihai Viteazu',
                'street_no' => '10',
                'locality' => 'București',
                'county' => 'București',
                'registry_no' => 'REG001',
                'record_date' => now(),
                'created_by' => $owner->id,
            ],
            [
                'cabinet_id' => $owner->cabinet_id,
                'first_name' => 'Ion',
                'last_name' => 'Ionescu',
                'cnp' => '1851234567890',
                'birth_date' => '1985-01-23',
                'id_series' => 'CD',
                'id_number' => '654321',
                'phone' => '0787654321',
                'email' => 'ion.ionescu@email.com',
                'street' => 'Strada Unirii',
                'street_no' => '25',
                'locality' => 'Cluj-Napoca',
                'county' => 'Cluj',
                'registry_no' => 'REG002',
                'record_date' => now(),
                'created_by' => $psiholog->id,
            ],
            [
                'cabinet_id' => $owner->cabinet_id,
                'first_name' => 'Ana',
                'last_name' => 'Marinescu',
                'cnp' => '2921234567890',
                'birth_date' => '1992-01-23',
                'id_series' => 'EF',
                'id_number' => '789012',
                'phone' => '0798765432',
                'email' => 'ana.marinescu@email.com',
                'street' => 'Strada Victoriei',
                'street_no' => '5',
                'locality' => 'Timișoara',
                'county' => 'Timiș',
                'registry_no' => 'REG003',
                'record_date' => now(),
                'created_by' => $owner->id,
            ],
        ];

        foreach ($clients as $clientData) {
            Client::create($clientData);
            $this->command->info("Client creat: {$clientData['first_name']} {$clientData['last_name']}");
        }

        $this->command->info('Seeder Client completat cu succes!');
        $this->command->info('Au fost creați 3 clienți pentru cabinetul de test.');
    }
}
