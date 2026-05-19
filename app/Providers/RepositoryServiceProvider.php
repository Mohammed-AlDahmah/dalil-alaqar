<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Repository Interfaces
use App\Repositories\Contracts\PropertyRepositoryInterface;
use App\Repositories\Contracts\OfficeRepositoryInterface;
use App\Repositories\Contracts\SubscriptionRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\GovernorateRepositoryInterface;
use App\Repositories\Contracts\DistrictRepositoryInterface;
use App\Repositories\Contracts\NeighborhoodRepositoryInterface;
use App\Repositories\Contracts\PropertyTypeRepositoryInterface;
use App\Repositories\Contracts\OfferTypeRepositoryInterface;
use App\Repositories\Contracts\AdvertisementRepositoryInterface;
use App\Repositories\Contracts\PromotionRepositoryInterface;
use App\Repositories\Contracts\CurrencyRepositoryInterface;
use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Repositories\Contracts\PermissionRepositoryInterface;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Repositories\Contracts\PlanRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use App\Repositories\Contracts\ComplaintRepositoryInterface;
use App\Repositories\Contracts\ConversationRepositoryInterface;

// Repository Implementations
use App\Repositories\PropertyRepository;
use App\Repositories\OfficeRepository;
use App\Repositories\SubscriptionRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\UserRepository;
use App\Repositories\GovernorateRepository;
use App\Repositories\DistrictRepository;
use App\Repositories\NeighborhoodRepository;
use App\Repositories\PropertyTypeRepository;
use App\Repositories\OfferTypeRepository;
use App\Repositories\AdvertisementRepository;
use App\Repositories\PromotionRepository;
use App\Repositories\CurrencyRepository;
use App\Repositories\RoleRepository;
use App\Repositories\PermissionRepository;
use App\Repositories\ActivityLogRepository;
use App\Repositories\PlanRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\ComplaintRepository;
use App\Repositories\ConversationRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Interface-to-implementation bindings for all repositories.
     */
    private array $repositories = [
        PropertyRepositoryInterface::class => PropertyRepository::class,
        OfficeRepositoryInterface::class => OfficeRepository::class,
        SubscriptionRepositoryInterface::class => SubscriptionRepository::class,
        PaymentRepositoryInterface::class => PaymentRepository::class,
        UserRepositoryInterface::class => UserRepository::class,
        GovernorateRepositoryInterface::class => GovernorateRepository::class,
        DistrictRepositoryInterface::class => DistrictRepository::class,
        NeighborhoodRepositoryInterface::class => NeighborhoodRepository::class,
        PropertyTypeRepositoryInterface::class => PropertyTypeRepository::class,
        OfferTypeRepositoryInterface::class => OfferTypeRepository::class,
        AdvertisementRepositoryInterface::class => AdvertisementRepository::class,
        PromotionRepositoryInterface::class => PromotionRepository::class,
        CurrencyRepositoryInterface::class => CurrencyRepository::class,
        RoleRepositoryInterface::class => RoleRepository::class,
        PermissionRepositoryInterface::class => PermissionRepository::class,
        ActivityLogRepositoryInterface::class => ActivityLogRepository::class,
        PlanRepositoryInterface::class => PlanRepository::class,
        ReviewRepositoryInterface::class => ReviewRepository::class,
        ComplaintRepositoryInterface::class => ComplaintRepository::class,
        ConversationRepositoryInterface::class => ConversationRepository::class,
    ];

    public function register(): void
    {
        foreach ($this->repositories as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }
}
