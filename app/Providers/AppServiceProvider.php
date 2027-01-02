<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Song;
use App\Observers\CategoryObserver;
use App\Observers\SongObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use Kreait\Firebase\JWT\IdTokenVerifier;
use Kreait\Firebase\Contract\Messaging;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            IdTokenVerifier::class, fn () => IdTokenVerifier::createWithProjectId(config('services.firebase.project_id'))
        );
        // base_path: en producción PHP corre desde public/, así que una ruta relativa no encontraría el JSON
        $this->app->singleton(Messaging::class, fn () => (new Factory)
            ->withServiceAccount(base_path(config('services.firebase.credentials')))
            ->createMessaging());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Vite::prefetch(concurrency: 3);
        Song::observe(SongObserver::class);
        Category::observe(CategoryObserver::class);
    }
}
