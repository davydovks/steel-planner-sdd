<?php

namespace App\Services\Api;

use App\Models\PartQuantity;
use OpenAPI\Server\Api\PartQuantitiesApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\PartQuantity as PartQuantityDto;
use OpenAPI\Server\Model\CreatePartQuantity;
use OpenAPI\Server\Model\UpdatePartQuantity;
use OpenAPI\Server\Model\NoContent204;

final class PartQuantitiesApiService extends AbstractCrudApi implements PartQuantitiesApiInterface
{
    public function partQuantitiesCreate(CreatePartQuantity $dto): PartQuantityDto|ApiError
    {
        return $this->create(PartQuantity::class, CreatePartQuantity::class, PartQuantityDto::class, $dto);
    }

    public function partQuantitiesDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(PartQuantity::class, $id);
    }

    public function partQuantitiesList(): array|ApiError
    {
        return $this->all(PartQuantity::class, PartQuantityDto::class);
    }

    public function partQuantitiesRead(int $id): PartQuantityDto|ApiError
    {
        return $this->read(PartQuantity::class, PartQuantityDto::class, $id);
    }

    public function partQuantitiesUpdate(int $id, UpdatePartQuantity $dto): PartQuantityDto|ApiError
    {
        return $this->update(PartQuantity::class, UpdatePartQuantity::class, PartQuantityDto::class, $id, $dto);
    }
}
