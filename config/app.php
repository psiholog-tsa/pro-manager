<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    */
    'name' => env('APP_NAME', 'Laravel'),

    // ... (restul setărilor de bază) ...

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | The service providers listed here will be automatically loaded on the
    | request to your application. Feel free to add your own providers in
    | this array to grant expanded functionality to your applications.
    |
    */

    'providers' => ServiceProvider::defaultProviders()->merge([
        /*
         * Provideri de pachete instalate
         */
        Spatie\Permission\PermissionServiceProvider::class, // Pachetul de Roluri/Permisiuni
        JeroenNoten\LaravelAdminLte\AdminLteServiceProvider::class, // Pachetul AdminLTE
        Nwidart\Modules\LaravelModulesServiceProvider::class, // Pachetul de Module

        /*
         * Provideri de module (Forțăm încărcarea Providerului de Clienți)
         * Deși Nwidart ar trebui să facă asta, o forțăm pentru a rezolva eroarea de rută.
         */
        Modules\Clients\Providers\ClientsServiceProvider::class, // <-- ADAUGĂ ACEASTĂ LINIE

    ])->toArray(),


    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases will be registered when this application
    | is started. However, feel free to register as many as you wish as
    | the aliases are "lazy" loaded so they don't hinder performance.
    |
    */

    'aliases' => Facade::defaultAliases()->merge([
        // 'Alias' => App\Facades\Alias::class,
    ])->toArray(),
];
