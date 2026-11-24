<?php

namespace App\Services\Api;

use App\Models\Stage;
use OpenAPI\Server\Api\StagesApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Stage as StageDto;

final class StagesApiService extends AbstractCrudApi implements StagesApiInterface
{
    public function stagesList(): array|ApiError
    {
        return $this->all(Stage::class, StageDto::class);
    }

    public function stagesRead(int $id): StageDto|ApiError
    {
        return $this->read(Stage::class, StageDto::class, $id);
    }
}
