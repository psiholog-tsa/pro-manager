<?php

namespace Modules\Clients\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cabinet_id', 'first_name', 'last_name', 'cnp', 'birth_date',
        'id_series', 'id_number', 'phone', 'email', 'street',
        'street_no', 'locality', 'county', 'registry_no', 'record_date',
        'created_by'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'record_date' => 'date',
    ];

    // ATENTIE: Definirea accessor/mutator pentru CNP criptat

    /**
     * Mutator: Cripteaza CNP inainte de a-l salva.
     */
    public function setCnpAttribute($value)
    {
        $this->attributes['cnp'] = $value ? Crypt::encryptString($value) : null;
    }

    /**
     * Accessor: Decripteaza CNP la citire.
     */
    public function getCnpAttribute($value): ?string
    {
        try {
            return $value ? Crypt::decryptString($value) : null;
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Returneaza null sau o eroare in caz de esec decriptare
            return null;
        }
    }

    /**
     * Accessor: Afiseaza o versiune mascata a CNP-ului pentru tabele/loguri.
     */
    public function getMaskedCnpAttribute(): ?string
    {
        $cnp = $this->getCnpAttribute($this->attributes['cnp']);
        if (!$cnp) {
            return null;
        }
        // Mascheaza primele 5 cifre
        return substr($cnp, 0, 1) . str_repeat('*', 5) . substr($cnp, 6);
    }

    /**
     * Relația cu Cabinet-ul
     */
    public function cabinet()
    {
        return $this->belongsTo(\Modules\Cabinets\Models\Cabinet::class);
    }

    /**
     * Relația cu utilizatorul care a creat clientul
     */
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}
