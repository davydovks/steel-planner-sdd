<?php

namespace App\Services\Api;

use DateTime;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use OpenAPI\Server\Model\ApiError;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionObject;
use ReflectionProperty;

/**
 * Преобразует Eloquent-модели в DTO OpenAPI и обратно.
 */
final class DtoMapper
{
    /** @var array<string, string> Имена DTO-свойств, которые не маппятся Str::snake(). */
    private const FIELD_OVERRIDES = ['tIN' => 'TIN'];

    public static function error(int $code, string $message): ApiError
    {
        return new ApiError($code, $message);
    }

    /**
     * Имена вложенных DTO-полей — их нужно подгрузить как связи Eloquent.
     *
     * @return list<string>
     */
    public static function relations(string $dtoClass): array
    {
        $relations = [];
        $constructor = (new ReflectionClass($dtoClass))->getConstructor();
        if ($constructor === null) {
            return $relations;
        }

        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();
            if ($type instanceof ReflectionNamedType
                && str_starts_with($type->getName(), 'OpenAPI\\Server\\Model\\')) {
                $relations[] = $parameter->getName();
            }
        }

        return $relations;
    }

    public static function toDto(Model $model, string $dtoClass): object
    {
        $arguments = [];
        $constructor = (new ReflectionClass($dtoClass))->getConstructor();
        if ($constructor === null) {
            throw new \LogicException("DTO {$dtoClass} has no constructor");
        }

        foreach ($constructor->getParameters() as $parameter) {
            $name = $parameter->getName();
            $key = self::FIELD_OVERRIDES[$name] ?? Str::snake($name);
            $value = $model->{$key};

            if ($value instanceof Model) {
                $relatedDto = 'OpenAPI\\Server\\Model\\'.class_basename($value);
                $value = self::toDto($value, $relatedDto);
            } elseif ($value instanceof DateTimeInterface && ! $value instanceof DateTime) {
                $value = DateTime::createFromInterface($value);
            }

            $arguments[] = $value;
        }

        return new $dtoClass(...$arguments);
    }

    /**
     * @return array<string, mixed>
     */
    public static function toAttributes(object $dto): array
    {
        $attributes = [];
        foreach ((new ReflectionObject($dto))->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            // Update<T> содержит необязательные поля, которые Serde оставляет неинициализированными.
            if (! $property->isInitialized($dto)) {
                continue;
            }

            $name = $property->getName();
            $key = self::FIELD_OVERRIDES[$name] ?? Str::snake($name);
            $attributes[$key] = $property->getValue($dto);
        }

        return $attributes;
    }
}
