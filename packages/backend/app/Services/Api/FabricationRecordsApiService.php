<?php

namespace App\Services\Api;

use App\Models\FabricationRecord;
use OpenAPI\Server\Api\FabricationRecordsApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\FabricationRecord as FabricationRecordDto;
use OpenAPI\Server\Model\CreateFabricationRecord;
use OpenAPI\Server\Model\UpdateFabricationRecord;
use OpenAPI\Server\Model\NoContent204;

final class FabricationRecordsApiService extends AbstractCrudApi implements FabricationRecordsApiInterface
{
    public function fabricationRecordsCreate(CreateFabricationRecord $dto): FabricationRecordDto|ApiError
    {
        return $this->create(FabricationRecord::class, CreateFabricationRecord::class, FabricationRecordDto::class, $dto);
    }

    public function fabricationRecordsDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(FabricationRecord::class, $id);
    }

    public function fabricationRecordsList(): array|ApiError
    {
        return $this->all(FabricationRecord::class, FabricationRecordDto::class);
    }

    public function fabricationRecordsRead(int $id): FabricationRecordDto|ApiError
    {
        return $this->read(FabricationRecord::class, FabricationRecordDto::class, $id);
    }

    public function fabricationRecordsUpdate(int $id, UpdateFabricationRecord $dto): FabricationRecordDto|ApiError
    {
        return $this->update(FabricationRecord::class, UpdateFabricationRecord::class, FabricationRecordDto::class, $id, $dto);
    }
}
