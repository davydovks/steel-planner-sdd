<?php

namespace App\Services\Api;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use OpenAPI\Server\Api\AuthApiInterface;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\AuthToken;
use OpenAPI\Server\Model\LoginRequest;
use OpenAPI\Server\Model\NoContent204;
use OpenAPI\Server\Model\User as UserDto;

final class AuthApiService implements AuthApiInterface
{
    public function authLogin(LoginRequest $loginRequest): AuthToken|ApiError
    {
        $user = User::query()->where('email', $loginRequest->email)->first();

        if ($user === null || ! Hash::check($loginRequest->password, $user->password)) {
            return DtoMapper::error(400, 'Неверные учётные данные');
        }

        return new AuthToken($user->createToken('steel-planner')->plainTextToken, 'Bearer');
    }

    public function authLogout(): NoContent204|ApiError
    {
        $user = Auth::guard('sanctum')->user();
        if (! $user instanceof User) {
            return DtoMapper::error(400, 'Токен недействителен');
        }

        $user->currentAccessToken()?->delete();

        return new NoContent204();
    }

    public function authMe(): UserDto|ApiError
    {
        $user = Auth::guard('sanctum')->user();
        if (! $user instanceof User) {
            return DtoMapper::error(400, 'Токен недействителен');
        }

        $user->loadMissing(DtoMapper::relations(UserDto::class));

        return DtoMapper::toDto($user, UserDto::class);
    }
}
