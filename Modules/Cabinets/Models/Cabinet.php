<?php

namespace Modules\Cabinets\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cabinet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'status',
        'issuer_name',
        'issuer_address',
        'issuer_email',
        'issuer_phone',
        'issuer_tax_id',
        'issuer_reg_code',
        'issuer_iban',
        'issuer_bank',
        'default_aviz_series',
        'default_stamp_series',
        'logo_path',
        'signature_path',
        'seal_path',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Relația cu utilizatorii din cabinet
     */
    public function users()
    {
        return $this->hasMany(\App\Models\User::class);
    }

    /**
     * Relația cu clienții din cabinet
     */
    public function clients()
    {
        return $this->hasMany(\Modules\Clients\Models\Client::class);
    }

    /**
     * Scope pentru cabinet-uri active
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Verifică dacă cabinet-ul este activ
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Returnează numărul total de utilizatori din cabinet
     */
    public function getUsersCountAttribute(): int
    {
        return $this->users()->count();
    }

    /**
     * Returnează numărul total de clienți din cabinet
     */
    public function getClientsCountAttribute(): int
    {
        return $this->clients()->count();
    }
}
