<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\AvizeWorkSec\Models\AvizeWorkSec;
use Modules\Clients\Models\Client;
use App\Models\User;
use Modules\Cabinets\Models\Cabinet;

class AvizeWorkSecSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Găsește cabinetul de test
        $cabinet = Cabinet::first();
        if (!$cabinet) {
            $this->command->error('Nu există niciun cabinet. Rulează CabinetSeeder mai întâi.');
            return;
        }

        // Găsește utilizatorii
        $superAdmin = User::role('SuperAdmin')->first();
        $owner = User::role('Owner')->where('cabinet_id', $cabinet->id)->first();
        $psiholog = User::role('Psiholog')->where('cabinet_id', $cabinet->id)->first();

        // Găsește clienții
        $clients = Client::where('cabinet_id', $cabinet->id)->get();

        if ($clients->isEmpty()) {
            $this->command->error('Nu există clienți. Rulează ClientSeeder mai întâi.');
            return;
        }

        $avizeData = [
            [
                'client_id' => $clients->first()->id,
                'created_by' => $psiholog ? $psiholog->id : $owner->id,
                'issue_date' => now()->subDays(30),
                'valid_until' => now()->addDays(335),
                'status' => 'issued',
                'employee_name' => 'Popescu Ion',
                'employee_position' => 'Inginer Senior',
                'employee_department' => 'Departamentul Tehnic',
                'employee_cnp' => '1801234567890',
                'company_name' => 'SC Constructii Moderne SRL',
                'company_address' => 'Str. Constructorilor nr. 15, București, Sector 1',
                'company_cui' => 'RO12345678',
                'company_contact_person' => 'Marinescu Ana',
                'company_phone' => '0212345678',
                'company_email' => 'hr@constructii-moderne.ro',
                'evaluation_results' => 'Evaluarea psihologică a evidențiat o persoană echilibrată, cu capacitate bună de concentrare și adaptabilitate la stres. Rezultatele testelor arată un nivel optim de performanță mentală.',
                'recommendations' => 'Se recomandă monitorizarea periodică a nivelului de stres și organizarea de sesiuni de team building pentru menținerea moralului echipei.',
                'restrictions' => 'Nu există restricții specifice pentru activitatea de inginer senior.',
                'observations' => 'Angajatul prezintă o atitudine pozitivă față de muncă și colaborare excelentă cu echipa.',
                'psychologist_name' => $psiholog ? $psiholog->name : $owner->name,
                'psychologist_license_number' => 'PSI-2024-001',
                'psychologist_signature_date' => now()->subDays(30),
            ],
            [
                'client_id' => $clients->skip(1)->first() ? $clients->skip(1)->first()->id : $clients->first()->id,
                'created_by' => $psiholog ? $psiholog->id : $owner->id,
                'issue_date' => now()->subDays(15),
                'valid_until' => now()->addDays(350),
                'status' => 'issued',
                'employee_name' => 'Ionescu Maria',
                'employee_position' => 'Manager Proiect',
                'employee_department' => 'Departamentul Management',
                'employee_cnp' => '2851234567890',
                'company_name' => 'SC Dezvoltare Imobiliara SRL',
                'company_address' => 'Bd. Aviatorilor nr. 45, București, Sector 1',
                'company_cui' => 'RO87654321',
                'company_contact_person' => 'Dumitrescu Andrei',
                'company_phone' => '0218765432',
                'company_email' => 'contact@dezvoltare-imobiliara.ro',
                'evaluation_results' => 'Evaluarea psihologică demonstrează o persoană cu leadership natural, capacitate de luare a deciziilor în condiții de presiune și abilități de comunicare excelente.',
                'recommendations' => 'Se recomandă dezvoltarea continuă a abilităților de leadership prin cursuri specializate și coaching individual.',
                'restrictions' => 'Nu există restricții pentru funcția de manager proiect.',
                'observations' => 'Angajata demonstrează o înțelegere profundă a responsabilităților funcției și o abordare strategică a managementului.',
                'psychologist_name' => $psiholog ? $psiholog->name : $owner->name,
                'psychologist_license_number' => 'PSI-2024-001',
                'psychologist_signature_date' => now()->subDays(15),
            ],
            [
                'client_id' => $clients->first()->id,
                'created_by' => $psiholog ? $psiholog->id : $owner->id,
                'issue_date' => now()->subDays(5),
                'valid_until' => null,
                'status' => 'draft',
                'employee_name' => 'Radu Cristian',
                'employee_position' => 'Tehnician IT',
                'employee_department' => 'Departamentul IT',
                'employee_cnp' => '1901234567890',
                'company_name' => 'SC Software Solutions SRL',
                'company_address' => 'Str. Programatorilor nr. 123, Cluj-Napoca',
                'company_cui' => 'RO11223344',
                'company_contact_person' => 'Moldovan Elena',
                'company_phone' => '0264123456',
                'company_email' => 'hr@software-solutions.ro',
                'evaluation_results' => 'Evaluarea în curs - rezultate preliminare pozitive.',
                'recommendations' => 'Se va finaliza evaluarea și se vor emite recomandările specifice.',
                'restrictions' => null,
                'observations' => 'Procesul de evaluare este în curs de finalizare.',
                'psychologist_name' => $psiholog ? $psiholog->name : $owner->name,
                'psychologist_license_number' => 'PSI-2024-001',
                'psychologist_signature_date' => now()->subDays(5),
            ]
        ];

        foreach ($avizeData as $avizData) {
            $aviz = new AvizeWorkSec($avizData);
            $aviz->cabinet_id = $cabinet->id;
            $aviz->series = $cabinet->default_aviz_series ?? 'AVZ';
            $aviz->generateNumber();
            $aviz->save();
        }

        $this->command->info('Au fost create ' . count($avizeData) . ' avize de securitate la locul de muncă.');
    }
}
