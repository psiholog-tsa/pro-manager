<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CabinetsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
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
            'Nume Cabinet',
            'Status',
            'Nume Emitent',
            'Adresă Emitent',
            'Email Emitent',
            'Telefon Emitent',
            'CUI',
            'Nr. Reg. Com.',
            'IBAN',
            'Bancă',
            'Seria Avize',
            'Seria Timbre',
            'Nr. Utilizatori',
            'Data Creării'
        ];
    }

    public function map($cabinet): array
    {
        return [
            $cabinet->id,
            $cabinet->name,
            ucfirst($cabinet->status),
            $cabinet->issuer_name,
            $cabinet->issuer_address,
            $cabinet->issuer_email,
            $cabinet->issuer_phone,
            $cabinet->issuer_tax_id,
            $cabinet->issuer_reg_code,
            $cabinet->issuer_iban,
            $cabinet->issuer_bank,
            $cabinet->default_aviz_series,
            $cabinet->default_stamp_series,
            $cabinet->users_count ?? $cabinet->users->count(),
            $cabinet->created_at ? $cabinet->created_at->format('d.m.Y H:i') : ''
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
            'B' => 25, // Nume Cabinet
            'C' => 12, // Status
            'D' => 25, // Nume Emitent
            'E' => 30, // Adresă Emitent
            'F' => 25, // Email Emitent
            'G' => 15, // Telefon Emitent
            'H' => 15, // CUI
            'I' => 15, // Nr. Reg. Com.
            'J' => 25, // IBAN
            'K' => 20, // Bancă
            'L' => 15, // Seria Avize
            'M' => 15, // Seria Timbre
            'N' => 12, // Nr. Utilizatori
            'O' => 18, // Data Creării
        ];
    }
}
