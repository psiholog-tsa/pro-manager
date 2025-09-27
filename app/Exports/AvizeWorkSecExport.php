<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Support\Collection;

class AvizeWorkSecExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths
{
    protected $avize;

    public function __construct(Collection $avize)
    {
        $this->avize = $avize;
    }

    public function collection()
    {
        return $this->avize;
    }

    public function headings(): array
    {
        return [
            'ID', 'Serie', 'Număr', 'Angajat', 'Funcția', 'Departament', 'CNP',
            'Companie', 'CUI', 'Adresa Companie', 'Persoană Contact', 'Telefon', 'Email',
            'Data Emiterii', 'Valabil Până', 'Status', 'Psiholog', 'Licență Psiholog',
            'Data Semnăturii', 'Rezultate Evaluare', 'Recomandări', 'Restricții',
            'Observații', 'Creat de', 'Cabinet', 'Data Creării'
        ];
    }

    public function map($aviz): array
    {
        return [
            $aviz->id,
            $aviz->series,
            $aviz->number,
            $aviz->employee_name,
            $aviz->employee_position,
            $aviz->employee_department ?? '',
            $aviz->masked_employee_cnp ?? '***',
            $aviz->company_name,
            $aviz->company_cui,
            $aviz->company_address,
            $aviz->company_contact_person ?? '',
            $aviz->company_phone ?? '',
            $aviz->company_email ?? '',
            $aviz->issue_date->format('d.m.Y'),
            $aviz->valid_until ? $aviz->valid_until->format('d.m.Y') : '',
            $aviz->status_label,
            $aviz->psychologist_name,
            $aviz->psychologist_license_number ?? '',
            $aviz->psychologist_signature_date->format('d.m.Y'),
            $aviz->evaluation_results ?? '',
            $aviz->recommendations ?? '',
            $aviz->restrictions ?? '',
            $aviz->observations ?? '',
            $aviz->creator->name ?? '',
            $aviz->cabinet->name ?? '',
            $aviz->created_at->format('d.m.Y H:i'),
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,  'B' => 10, 'C' => 10, 'D' => 25, 'E' => 20, 'F' => 20, 'G' => 15,
            'H' => 25, 'I' => 15, 'J' => 30, 'K' => 20, 'L' => 15, 'M' => 25, 'N' => 15,
            'O' => 15, 'P' => 15, 'Q' => 20, 'R' => 15, 'S' => 18, 'T' => 30, 'U' => 30,
            'V' => 30, 'W' => 30, 'X' => 20, 'Y' => 25, 'Z' => 18,
        ];
    }
}
