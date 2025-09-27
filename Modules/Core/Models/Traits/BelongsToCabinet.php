<?php

namespace Modules\Core\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

trait BelongsToCabinet
{
    /**
     * Aplica mutatorul la salvarea modelului.
     */
    protected static function bootBelongsToCabinet()
    {
        // 1. Setează cabinet_id automat la salvare (Mutator)
        static::creating(function ($model) {
            $currentCabinetId = session('current_cabinet_id');

            // Doar daca exista un cabinet_id setat si modelul il accepta
            if ($currentCabinetId && empty($model->cabinet_id) && Schema::hasColumn($model->getTable(), 'cabinet_id')) {
                 $model->cabinet_id = $currentCabinetId;
            }
        });
    }

    /**
     * Definește relația cu modelul Cabinet.
     */
    public function cabinet()
    {
        // Presupunem ca modelul Cabinet e in App/Models
        return $this->belongsTo(\App\Models\Cabinet::class);
    }

    /**
     * Permite suprascrierea Global Scope-ului temporar.
     */
    public static function withoutCabinetScope()
    {
        return static::withoutGlobalScope('cabinet');
    }
}
