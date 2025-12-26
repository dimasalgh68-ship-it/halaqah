<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Memorization;
use App\Models\Halaqah;
use App\Observers\AuditLogObserver;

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
        if ($this->app->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // Attach audit observer to main models (do NOT attach to AuditLog itself)
        Student::observe(AuditLogObserver::class);
        Attendance::observe(AuditLogObserver::class);
        Memorization::observe(AuditLogObserver::class);
        Halaqah::observe(AuditLogObserver::class);
    }
}
