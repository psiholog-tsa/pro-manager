<?php

namespace Modules\Cabinets\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class CabinetsServiceProvider extends ServiceProvider
{
    /**
     * Înregistrează serviciile în container.
     */
    public function register(): void
    {
        //
    }

    /**
     * Pornește serviciile modulului.
     */
    public function boot(): void
    {
        $this->mapWebRoutes();
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'cabinets');
    }

    /**
     * Definește rutele web pentru modul.
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->group(__DIR__ . '/../Routes/web.php');
    }
}
