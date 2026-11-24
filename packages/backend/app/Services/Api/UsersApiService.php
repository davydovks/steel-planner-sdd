<?php

namespace App\Services\Api;

use App\Models\User;
use OpenAPI\Server\Api\UsersApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\User as UserDto;
use OpenAPI\Server\Model\CreateUser;
use OpenAPI\Server\Model\UpdateUser;
use OpenAPI\Server\Model\NoContent204;

final class UsersApiService extends AbstractCrudApi implements UsersApiInterface
{
    public function usersCreate(CreateUser $dto): UserDto|ApiError
    {
        return $this->create(User::class, CreateUser::class, UserDto::class, $dto);
    }

    public function usersDelete(int $id): NoContent204|ApiError
    {
        return $this->delete(User::class, $id);
    }

    public function usersList(): array|ApiError
    {
        return $this->all(User::class, UserDto::class);
    }

    public function usersRead(int $id): UserDto|ApiError
    {
        return $this->read(User::class, UserDto::class, $id);
    }

    public function usersUpdate(int $id, UpdateUser $dto): UserDto|ApiError
    {
        return $this->update(User::class, UpdateUser::class, UserDto::class, $id, $dto);
    }
}
