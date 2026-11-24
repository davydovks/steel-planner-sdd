<?php

namespace App\Services\Api;

use App\Models\Order;
use OpenAPI\Server\Api\OrdersApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Order as OrderDto;
use OpenAPI\Server\Model\CreateOrder;
use OpenAPI\Server\Model\UpdateOrder;
use OpenAPI\Server\Model\NoContent204;

final class OrdersApiService extends AbstractCrudApi implements OrdersApiInterface
{
    public function ordersCreate(CreateOrder $dto): OrderDto|ApiError
    {
        return $this->create(Order::class, CreateOrder::class, OrderDto::class, $dto);
    }

    public function ordersDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(Order::class, $id);
    }

    public function ordersList(): array|ApiError
    {
        return $this->all(Order::class, OrderDto::class);
    }

    public function ordersRead(int $id): OrderDto|ApiError
    {
        return $this->read(Order::class, OrderDto::class, $id);
    }

    public function ordersUpdate(int $id, UpdateOrder $dto): OrderDto|ApiError
    {
        return $this->update(Order::class, UpdateOrder::class, OrderDto::class, $id, $dto);
    }
}
