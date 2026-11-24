<?php

namespace App\Services\Api;

use App\Models\Customer;
use OpenAPI\Server\Api\CustomersApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Customer as CustomerDto;
use OpenAPI\Server\Model\CreateCustomer;
use OpenAPI\Server\Model\UpdateCustomer;
use OpenAPI\Server\Model\NoContent204;

final class CustomersApiService extends AbstractCrudApi implements CustomersApiInterface
{
    public function customersCreate(CreateCustomer $dto): CustomerDto|ApiError
    {
        return $this->create(Customer::class, CreateCustomer::class, CustomerDto::class, $dto);
    }

    public function customersDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(Customer::class, $id);
    }

    public function customersList(): array|ApiError
    {
        return $this->all(Customer::class, CustomerDto::class);
    }

    public function customersRead(int $id): CustomerDto|ApiError
    {
        return $this->read(Customer::class, CustomerDto::class, $id);
    }

    public function customersUpdate(int $id, UpdateCustomer $dto): CustomerDto|ApiError
    {
        return $this->update(Customer::class, UpdateCustomer::class, CustomerDto::class, $id, $dto);
    }
}
