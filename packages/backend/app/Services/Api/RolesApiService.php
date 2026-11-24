<?php

namespace App\Services\Api;

use App\Models\Role;
use OpenAPI\Server\Api\RolesApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\Role as RoleDto;

final class RolesApiService extends AbstractCrudApi implements RolesApiInterface
{
    public function rolesList(): array|ApiError
    {
        return $this->all(Role::class, RoleDto::class);
    }

    public function rolesRead(int $id): RoleDto|ApiError
    {
        return $this->read(Role::class, RoleDto::class, $id);
    }
}
