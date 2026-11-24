<?php

namespace App\Services\Api;

use App\Models\Qualification;
use OpenAPI\Server\Api\QualificationsApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Qualification as QualificationDto;
use OpenAPI\Server\Model\CreateQualification;
use OpenAPI\Server\Model\UpdateQualification;
use OpenAPI\Server\Model\NoContent204;

final class QualificationsApiService extends AbstractCrudApi implements QualificationsApiInterface
{
    public function qualificationsCreate(CreateQualification $dto): QualificationDto|ApiError
    {
        return $this->create(Qualification::class, CreateQualification::class, QualificationDto::class, $dto);
    }

    public function qualificationsDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(Qualification::class, $id);
    }

    public function qualificationsList(): array|ApiError
    {
        return $this->all(Qualification::class, QualificationDto::class);
    }

    public function qualificationsRead(int $id): QualificationDto|ApiError
    {
        return $this->read(Qualification::class, QualificationDto::class, $id);
    }

    public function qualificationsUpdate(int $id, UpdateQualification $dto): QualificationDto|ApiError
    {
        return $this->update(Qualification::class, UpdateQualification::class, QualificationDto::class, $id, $dto);
    }
}
