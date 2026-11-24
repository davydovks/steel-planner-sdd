<?php

namespace App\Services\Api;

use App\Models\Operator;
use OpenAPI\Server\Api\OperatorsApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Operator as OperatorDto;
use OpenAPI\Server\Model\CreateOperator;
use OpenAPI\Server\Model\UpdateOperator;
use OpenAPI\Server\Model\NoContent204;

final class OperatorsApiService extends AbstractCrudApi implements OperatorsApiInterface
{
    public function operatorsCreate(CreateOperator $dto): OperatorDto|ApiError
    {
        return $this->create(Operator::class, CreateOperator::class, OperatorDto::class, $dto);
    }

    public function operatorsDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(Operator::class, $id);
    }

    public function operatorsList(): array|ApiError
    {
        return $this->all(Operator::class, OperatorDto::class);
    }

    public function operatorsRead(int $id): OperatorDto|ApiError
    {
        return $this->read(Operator::class, OperatorDto::class, $id);
    }

    public function operatorsUpdate(int $id, UpdateOperator $dto): OperatorDto|ApiError
    {
        return $this->update(Operator::class, UpdateOperator::class, OperatorDto::class, $id, $dto);
    }
}
