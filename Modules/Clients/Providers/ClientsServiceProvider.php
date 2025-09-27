<?php

namespace Modules\Clients\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class ClientsServiceProvider extends ServiceProvider
{
    /**
     * Inregistreaza serviciile in container.
     */
    public function register(): void
    {
        //
    }

    /**
     * Porneste serviciile modulului.
     */
    public function boot(): void
    {
        $this->mapWebRoutes();
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'clients');
    }

    /**
     * Definește rutele web pentru modul.
     */
    protected function mapWebRoutes(): void
    {
        // Incarca rutele din fisierul web.php al modulului, protejat de middleware-ul 'web'
        Route::middleware('web')
            ->group(__DIR__ . '/../Routes/web.php');
    }
}
