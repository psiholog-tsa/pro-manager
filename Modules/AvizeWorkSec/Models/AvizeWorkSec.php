<?php

namespace Modules\AvizeWorkSec\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use Modules\Cabinets\Models\Cabinet;
use Modules\Clients\Models\Client;
use Illuminate\Support\Facades\Crypt;

class AvizeWorkSec extends Model
{
    use HasFactory;

    protected $table = 'avize_work_sec';

    protected $fillable = [
        'cabinet_id',
        'client_id',
        'created_by',
        'nrcrt',
        'nraviz',
        'nrcontr',
        'dataaviz',
        'datacontract',
        'invederea',
        'apt_inapt',
        'alteconcluzii',
        'concluziiapt',
        'concluziiinapt',
        'concluziialte',
        'observatii',
        'recomandari',
        'timbre',
        'specialitatea',
        'obiectul_contractului',
        'nota',
        'durata_contractului',
        'semnatura',
        'pret_per_sedinta',
        'numar_sedinte',
        'clauze_suplimentare',
    ];

    protected $casts = [
        'dataaviz' => 'date',
        'datacontract' => 'date',
        'pret_per_sedinta' => 'decimal:2',
    ];

    /**
     * Relația cu Cabinet-ul
     */
    public function cabinet(): BelongsTo
    {
        return $this->belongsTo(Cabinet::class);
    }

    /**
     * Relația cu Clientul
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relația cu Psihologul care a creat avizul
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get specialitatea label
     */
    public function getSpecialitateaLabelAttribute(): string
    {
        return match($this->specialitatea) {
            'PMO' => 'Psihologie Organizațională și Muncii',
            'SN' => 'Securitate Națională',
            'CLINIC' => 'Psihologie Clinică',
            default => $this->specialitatea ?? 'Necunoscut',
        };
    }

    /**
     * Get apt_inapt label
     */
    public function getAptInaptLabelAttribute(): string
    {
        return match($this->apt_inapt) {
            'apt' => 'Apt',
            'inapt' => 'Inapt',
            default => $this->apt_inapt ?? 'Necunoscut',
        };
    }

    /**
     * Generate aviz number
     */
    public function generateNumber()
    {
        if (!$this->nraviz) {
            $lastAviz = static::where('cabinet_id', $this->cabinet_id)
                                ->orderBy('id', 'desc')
                                ->first();
            $lastNumber = $lastAviz ? (int) $lastAviz->nraviz : 0;
            $this->nraviz = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        }
        
        return $this->nraviz;
    }

    /**
     * Check if aviz is expired
     */
    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast();
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'draft' => 'badge-secondary',
            'issued' => 'badge-success',
            'expired' => 'badge-warning',
            'cancelled' => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Get status label in Romanian
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Ciornă',
            'issued' => 'Emis',
            'expired' => 'Expirat',
            'cancelled' => 'Anulat',
            default => 'Necunoscut',
        };
    }

    /**
     * Scope for cabinet multitenancy
     */
    public function scopeForCabinet($query, $cabinetId)
    {
        return $query->where('cabinet_id', $cabinetId);
    }

    /**
     * Scope for creator
     */
    public function scopeForCreator($query, $userId)
    {
        return $query->where('created_by', $userId);
    }
}
