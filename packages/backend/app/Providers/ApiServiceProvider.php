<?php

namespace App\Providers;

use App\Services\Api\AuthApiService;
use App\Services\Api\CustomerTypesApiService;
use App\Services\Api\CustomersApiService;
use App\Services\Api\FabricationRecordsApiService;
use App\Services\Api\OperatorsApiService;
use App\Services\Api\OrdersApiService;
use App\Services\Api\PartQuantitiesApiService;
use App\Services\Api\PartsApiService;
use App\Services\Api\ProductionRecordsApiService;
use App\Services\Api\QualificationsApiService;
use App\Services\Api\RolesApiService;
use App\Services\Api\StagesApiService;
use App\Services\Api\StructuresApiService;
use App\Services\Api\UsersApiService;
use Illuminate\Support\ServiceProvider;
use OpenAPI\Server\Api\AuthApiInterface;
use OpenAPI\Server\Api\CustomerTypesApiInterface;
use OpenAPI\Server\Api\CustomersApiInterface;
use OpenAPI\Server\Api\FabricationRecordsApiInterface;
use OpenAPI\Server\Api\OperatorsApiInterface;
use OpenAPI\Server\Api\OrdersApiInterface;
use OpenAPI\Server\Api\PartQuantitiesApiInterface;
use OpenAPI\Server\Api\PartsApiInterface;
use OpenAPI\Server\Api\ProductionRecordsApiInterface;
use OpenAPI\Server\Api\QualificationsApiInterface;
use OpenAPI\Server\Api\RolesApiInterface;
use OpenAPI\Server\Api\StagesApiInterface;
use OpenAPI\Server\Api\StructuresApiInterface;
use OpenAPI\Server\Api\UsersApiInterface;

final class ApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $bindings = [
            AuthApiInterface::class => AuthApiService::class,
            CustomerTypesApiInterface::class => CustomerTypesApiService::class,
            CustomersApiInterface::class => CustomersApiService::class,
            OrdersApiInterface::class => OrdersApiService::class,
            StructuresApiInterface::class => StructuresApiService::class,
            PartsApiInterface::class => PartsApiService::class,
            PartQuantitiesApiInterface::class => PartQuantitiesApiService::class,
            RolesApiInterface::class => RolesApiService::class,
            StagesApiInterface::class => StagesApiService::class,
            UsersApiInterface::class => UsersApiService::class,
            OperatorsApiInterface::class => OperatorsApiService::class,
            QualificationsApiInterface::class => QualificationsApiService::class,
            ProductionRecordsApiInterface::class => ProductionRecordsApiService::class,
            FabricationRecordsApiInterface::class => FabricationRecordsApiService::class,
        ];

        foreach ($bindings as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }
}
