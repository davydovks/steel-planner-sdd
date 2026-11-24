<?php

namespace App\Services\Api;

use App\Models\Structure;
use OpenAPI\Server\Api\StructuresApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Structure as StructureDto;
use OpenAPI\Server\Model\CreateStructure;
use OpenAPI\Server\Model\UpdateStructure;
use OpenAPI\Server\Model\NoContent204;

final class StructuresApiService extends AbstractCrudApi implements StructuresApiInterface
{
    public function structuresCreate(CreateStructure $dto): StructureDto|ApiError
    {
        return $this->create(Structure::class, CreateStructure::class, StructureDto::class, $dto);
    }

    public function structuresDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(Structure::class, $id);
    }

    public function structuresList(): array|ApiError
    {
        return $this->all(Structure::class, StructureDto::class);
    }

    public function structuresRead(int $id): StructureDto|ApiError
    {
        return $this->read(Structure::class, StructureDto::class, $id);
    }

    public function structuresUpdate(int $id, UpdateStructure $dto): StructureDto|ApiError
    {
        return $this->update(Structure::class, UpdateStructure::class, StructureDto::class, $id, $dto);
    }
}
