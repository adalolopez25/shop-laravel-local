<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Útil para compatibilidad, aunque Postgres maneja bien longitudes mayores
        Schema::defaultStringLength(191);

        Paginator::useTailwind();

        // Forzar HTTPS en Render
        // Usamos check de APP_ENV o simplemente si la URL tiene https
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        if (app()->runningInConsole() && env('APP_ENV') === 'production') {
            $this->createStorageLink();
        }
        /**
         * Tip adicional para Render/Postgres:
         * Si notas que los links de paginación a veces pierden el 'https',
         * puedes forzar el root de la URL.

         */
        if ($this->app->environment('production')) {
            $this->app['request']->server->set('HTTPS', true);
        }
    }

    protected function createStorageLink()
    {
        $target = storage_path('app/public');
        $link = public_path('storage');

        if (!file_exists($link)) {
            symlink($target, $link);
        }
    }
}
