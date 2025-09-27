<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;

trait Exportable
{
    /**
     * Export data to PDF
     */
    public function exportToPdf($data, $filename, $view, $title = null)
    {
        $title = $title ?? $filename;
        
        $pdf = Pdf::loadView($view, [
            'data' => $data,
            'title' => $title,
            'generated_at' => now()->format('d.m.Y H:i'),
            'generated_by' => auth()->user()->name ?? 'Sistem'
        ]);
        
        $pdf->setPaper('A4', 'landscape');
        
        // Setează fontul pentru diacritice românești
        $pdf->getDomPDF()->getOptions()->setDefaultFont('DejaVu Sans');
        
        return $pdf->download($filename . '_' . now()->format('Y-m-d_H-i') . '.pdf');
    }

    /**
     * Export data to Excel
     */
    public function exportToExcel($data, $filename, $exportClass)
    {
        return Excel::download(new $exportClass($data), $filename . '_' . now()->format('Y-m-d_H-i') . '.xlsx');
    }

    /**
     * Get filtered data for export based on user role
     */
    protected function getExportData($model, $query = null)
    {
        $user = auth()->user();
        
        if (!$query) {
            $query = $model::query();
        }
        
        // Apply role-based filtering
        if ($user->hasRole('SuperAdmin')) {
            // SuperAdmin sees all data
            return $query;
        } elseif ($user->hasRole(['Owner', 'Psiholog'])) {
            // Owner and Psiholog see only their cabinet data
            if (method_exists($model, 'scopeCabinet')) {
                return $query->cabinet($user->cabinet_id);
            }
            
            // Fallback for models with cabinet_id column
            if (in_array('cabinet_id', $model::make()->getFillable())) {
                return $query->where('cabinet_id', $user->cabinet_id);
            }
        }
        
        return $query;
    }

    /**
     * Format data for export
     */
    protected function formatExportData($data, $columns)
    {
        if ($data instanceof Collection) {
            $data = $data->toArray();
        }
        
        return collect($data)->map(function ($item) use ($columns) {
            $formatted = [];
            foreach ($columns as $column => $label) {
                if (is_array($item)) {
                    $value = $item[$column] ?? '';
                } else {
                    $value = $item->$column ?? '';
                }
                
                // Format specific data types
                if ($column === 'created_at' || $column === 'updated_at') {
                    $value = $value ? \Carbon\Carbon::parse($value)->format('d.m.Y H:i') : '';
                } elseif ($column === 'cnp' && $value) {
                    // Decrypt CNP if needed
                    $value = $this->decryptCnp($value);
                }
                
                $formatted[$label] = $value;
            }
            return $formatted;
        });
    }

    /**
     * Decrypt CNP for export
     */
    protected function decryptCnp($encryptedCnp)
    {
        if (!$encryptedCnp) return '';
        
        try {
            // Verifică dacă este deja decriptat sau format invalid
            if (!is_string($encryptedCnp) || strlen($encryptedCnp) < 20) {
                return $encryptedCnp; // Probabil deja în format text simplu
            }
            
            return decrypt($encryptedCnp);
        } catch (\Exception $e) {
            return '***'; // Masked CNP if decryption fails
        }
    }

    /**
     * Get default columns for export
     */
    protected function getDefaultColumns()
    {
        return [
            'id' => 'ID',
            'created_at' => 'Data Creării',
            'updated_at' => 'Data Actualizării'
        ];
    }
}
