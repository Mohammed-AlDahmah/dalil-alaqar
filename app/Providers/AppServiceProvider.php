<?php

namespace App\Providers;

use App\Models\Governorate;
use App\Models\OfferType;
use App\Models\Office;
use App\Models\Property;
use App\Models\PropertyType;
use App\Observers\GovernorateObserver;
use App\Observers\OfferTypeObserver;
use App\Observers\OfficeObserver;
use App\Observers\PropertyObserver;
use App\Observers\PropertyTypeObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->configureRateLimiting();
        $this->registerObservers();
    }

    /**
     * Register model observers.
     */
    protected function registerObservers(): void
    {
        Property::observe(PropertyObserver::class);
        Office::observe(OfficeObserver::class);
        Governorate::observe(GovernorateObserver::class);
        PropertyType::observe(PropertyTypeObserver::class);
        OfferType::observe(OfferTypeObserver::class);
    }

    /**
     * Configure rate limiters for authentication and API endpoints.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('office-login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('forgot-password', function (Request $request) {
            return Limit::perMinute(3)->by($request->input('email', $request->ip()));
        });

        RateLimiter::for('n8n-webhook', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('chatbot', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
