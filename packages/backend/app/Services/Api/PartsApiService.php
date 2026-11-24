<?php

namespace App\Services\Api;

use App\Models\Part;
use OpenAPI\Server\Api\PartsApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Part as PartDto;
use OpenAPI\Server\Model\CreatePart;
use OpenAPI\Server\Model\UpdatePart;
use OpenAPI\Server\Model\NoContent204;

final class PartsApiService extends AbstractCrudApi implements PartsApiInterface
{
    public function partsCreate(CreatePart $dto): PartDto|ApiError
    {
        return $this->create(Part::class, CreatePart::class, PartDto::class, $dto);
    }

    public function partsDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(Part::class, $id);
    }

    public function partsList(): array|ApiError
    {
        return $this->all(Part::class, PartDto::class);
    }

    public function partsRead(int $id): PartDto|ApiError
    {
        return $this->read(Part::class, PartDto::class, $id);
    }

    public function partsUpdate(int $id, UpdatePart $dto): PartDto|ApiError
    {
        return $this->update(Part::class, UpdatePart::class, PartDto::class, $id, $dto);
    }
}
