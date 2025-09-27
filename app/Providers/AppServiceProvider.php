<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Database\Eloquent\Model; // Adauga clasa Model
use Modules\Core\Models\Traits\BelongsToCabinet; // Adauga Trait-ul

class AppServiceProvider extends ServiceProvider
{
    /**
     * Inregistreaza serviciile in container.
     */
    public function register(): void
    {
        //
    }

    /**
     * Porneste serviciile aplicatiei.
     */
    public function boot(): void
    {
        // 1. Logica pentru SuperAdmin (P2)
        Gate::before(function (User $user, string $ability) {
            if ($user->hasRole('SuperAdmin')) {
                return true;
            }
        });

        // 2. Implementarea Global Scope pentru Multitenancy
        Model::addGlobalScope('cabinet', function (\Illuminate\Database\Eloquent\Builder $builder) {
            $currentCabinetId = session('current_cabinet_id');
            $model = $builder->getModel();

            // Aplicăm scope-ul doar pe modelele care folosesc Trait-ul BelongsToCabinet
            if (in_array(BelongsToCabinet::class, class_uses_recursive($model))) {

                 // Aplicăm scope-ul doar dacă ID-ul cabinetului este setat în sesiune
                 if ($currentCabinetId) {
                    $builder->where($model->getTable() . '.cabinet_id', $currentCabinetId);
                 }
            }
        });
    }
}
