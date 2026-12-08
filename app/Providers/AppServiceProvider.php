<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Sesión 5: si olvidas un with() (problema N+1), en desarrollo salta un error para avisarte
        Model::preventLazyLoading(! app()->isProduction());

        // Sesión 5: estilo de los enlaces de paginación {{ $activities->links() }}
        Paginator::defaultView('pagination::bootstrap-4');
    }
}
