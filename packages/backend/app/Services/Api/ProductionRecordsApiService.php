<?php

namespace App\Services\Api;

use App\Models\ProductionRecord;
use OpenAPI\Server\Api\ProductionRecordsApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\ProductionRecord as ProductionRecordDto;
use OpenAPI\Server\Model\CreateProductionRecord;
use OpenAPI\Server\Model\UpdateProductionRecord;
use OpenAPI\Server\Model\NoContent204;

final class ProductionRecordsApiService extends AbstractCrudApi implements ProductionRecordsApiInterface
{
    public function productionRecordsCreate(CreateProductionRecord $dto): ProductionRecordDto|ApiError
    {
        return $this->create(ProductionRecord::class, CreateProductionRecord::class, ProductionRecordDto::class, $dto);
    }

    public function productionRecordsDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(ProductionRecord::class, $id);
    }

    public function productionRecordsList(): array|ApiError
    {
        return $this->all(ProductionRecord::class, ProductionRecordDto::class);
    }

    public function productionRecordsRead(int $id): ProductionRecordDto|ApiError
    {
        return $this->read(ProductionRecord::class, ProductionRecordDto::class, $id);
    }

    public function productionRecordsUpdate(int $id, UpdateProductionRecord $dto): ProductionRecordDto|ApiError
    {
        return $this->update(ProductionRecord::class, UpdateProductionRecord::class, ProductionRecordDto::class, $id, $dto);
    }
}
