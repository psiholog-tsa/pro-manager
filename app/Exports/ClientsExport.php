<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nume',
            'Prenume',
            'CNP',
            'Data Nașterii',
            'Seria CI',
            'Nr. CI',
            'Telefon',
            'Email',
            'Strada',
            'Nr. Strada',
            'Localitatea',
            'Județul',
            'Nr. Registru',
            'Data Înregistrării',
            'Creat de',
            'Cabinet',
            'Data Creării'
        ];
    }

    public function map($client): array
    {
        return [
            $client->id,
            $client->last_name,
            $client->first_name,
            $client->masked_cnp ?? '***',
            $client->birth_date ? \Carbon\Carbon::parse($client->birth_date)->format('d.m.Y') : '',
            $client->id_series,
            $client->id_number,
            $client->phone,
            $client->email,
            $client->street,
            $client->street_no,
            $client->locality,
            $client->county,
            $client->registry_no,
            $client->record_date ? \Carbon\Carbon::parse($client->record_date)->format('d.m.Y') : '',
            $client->creator->name ?? '',
            $client->cabinet->name ?? '',
            $client->created_at ? $client->created_at->format('d.m.Y H:i') : ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,  // ID
            'B' => 15, // Nume
            'C' => 15, // Prenume
            'D' => 15, // CNP
            'E' => 12, // Data Nașterii
            'F' => 10, // Seria CI
            'G' => 15, // Nr. CI
            'H' => 15, // Telefon
            'I' => 25, // Email
            'J' => 20, // Strada
            'K' => 10, // Nr. Strada
            'L' => 15, // Localitatea
            'M' => 15, // Județul
            'N' => 15, // Nr. Registru
            'O' => 15, // Data Înregistrării
            'P' => 20, // Creat de
            'Q' => 25, // Cabinet
            'R' => 18, // Data Creării
        ];
    }

    private function decryptCnp($encryptedCnp)
    {
        if (!$encryptedCnp) return '';
        
        try {
            // Verifică dacă este deja decriptat (nu începe cu base64)
            if (!is_string($encryptedCnp) || strlen($encryptedCnp) < 20) {
                return $encryptedCnp; // Probabil deja în format text simplu
            }
            
            return decrypt($encryptedCnp);
        } catch (\Exception $e) {
            return '***'; // Masked CNP if decryption fails
        }
    }
}
