<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// Repositories
use App\Repositories\UserRepository;
use App\Repositories\AreaRepository;
use App\Repositories\DistrictRepository;
use App\Repositories\GovernorateRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\PropertyTypeRepository;
use App\Repositories\OfferTypeRepository;
// Models
use App\Models\User;
use App\Models\Area;
use App\Models\District;
use App\Models\Governorate;
use App\Models\Payment;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\OfferType;

// Services
use App\Services\UserService;
use App\Services\AreaService;
use App\Services\DistrictService;
use App\Services\GovernorateService;
use App\Services\PropertyService;
use App\Services\PropertyTypeService;
use App\Services\OfferTypeService;


class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(UserRepository::class, fn($app) => new UserRepository($app->make(User::class)));
        $this->app->bind(AreaRepository::class, fn($app) => new AreaRepository($app->make(Area::class)));
        $this->app->bind(DistrictRepository::class, fn($app) => new DistrictRepository($app->make(District::class)));
        $this->app->bind(GovernorateRepository::class, fn($app) => new GovernorateRepository($app->make(Governorate::class)));
        $this->app->bind(PaymentRepository::class, fn($app) => new PaymentRepository($app->make(Payment::class)));
        $this->app->bind(PropertyRepository::class, fn($app) => new PropertyRepository($app->make(Property::class)));
        $this->app->bind(PropertyTypeRepository::class, fn($app) => new PropertyTypeRepository($app->make(PropertyType::class)));
        $this->app->bind(OfferTypeRepository::class, fn($app) => new OfferTypeRepository($app->make(OfferType::class)));
        

        // Bind Services to their Repositories
        $this->app->bind(UserService::class, fn($app) => new UserService($app->make(UserRepository::class)));
        $this->app->bind(AreaService::class, fn($app) => new AreaService($app->make(AreaRepository::class)));
        $this->app->bind(DistrictService::class, fn($app) => new DistrictService($app->make(DistrictRepository::class)));
        $this->app->bind(GovernorateService::class, fn($app) => new GovernorateService($app->make(GovernorateRepository::class)));
        $this->app->bind(PropertyService::class, fn($app) => new PropertyService($app->make(PropertyRepository::class)));
        $this->app->bind(PropertyTypeService::class, fn($app) => new PropertyTypeService($app->make(PropertyTypeRepository::class)));
        $this->app->bind(OfferTypeService::class, fn($app) => new OfferTypeService($app->make(OfferTypeRepository::class)));
    }
}
