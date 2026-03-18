<?php

namespace App\Providers;

use App\Models\ConservationActivity;
use App\Models\EnvironmentalReport;
use App\Models\TourismEvent;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useBootstrap();

        \Illuminate\Support\Facades\Route::model('conservation', ConservationActivity::class);
        \Illuminate\Support\Facades\Route::model('environmental', EnvironmentalReport::class);
        \Illuminate\Support\Facades\Route::model('events', TourismEvent::class);
        \Illuminate\Support\Facades\Route::model('event', TourismEvent::class);
        \Illuminate\Support\Facades\Route::model('conservation_activity', ConservationActivity::class);
    }
}
