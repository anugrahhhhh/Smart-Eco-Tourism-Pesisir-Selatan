<?php

namespace App\Providers;

use App\Models\TourismEvent;
use App\Models\ConservationActivity;
use App\Models\EnvironmentalReport;
use App\Models\Volunteer;
use App\Policies\TourismEventPolicy;
use App\Policies\ConservationActivityPolicy;
use App\Policies\EnvironmentalReportPolicy;
use App\Policies\VolunteerPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        TourismEvent::class => TourismEventPolicy::class,
        ConservationActivity::class => ConservationActivityPolicy::class,
        EnvironmentalReport::class => EnvironmentalReportPolicy::class,
        Volunteer::class => VolunteerPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
