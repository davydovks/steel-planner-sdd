<?php

namespace App\Services\Api;

use App\Models\CustomerType;
use OpenAPI\Server\Api\CustomerTypesApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\CustomerType as CustomerTypeDto;

final class CustomerTypesApiService extends AbstractCrudApi implements CustomerTypesApiInterface
{
    public function customerTypesList(): array|ApiError
    {
        return $this->all(CustomerType::class, CustomerTypeDto::class);
    }

    public function customerTypesRead(int $id): CustomerTypeDto|ApiError
    {
        return $this->read(CustomerType::class, CustomerTypeDto::class, $id);
    }
}
