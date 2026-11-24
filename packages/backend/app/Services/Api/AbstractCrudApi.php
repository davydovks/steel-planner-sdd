<?php

namespace App\Services\Api;

use Illuminate\Database\Eloquent\Model;
use OpenAPI\Server\Model\ApiError;
use OpenAPI\Server\Model\NoContent204;

abstract class AbstractCrudApi
{
    /**
     * @param class-string<Model> $modelClass
     * @param class-string       $dtoClass
     */
    protected function all(string $modelClass, string $dtoClass): array
    {
        return $modelClass::query()
            ->with(DtoMapper::relations($dtoClass))
            ->get()
            ->map(static fn (Model $model): object => DtoMapper::toDto($model, $dtoClass))
            ->all();
    }

    /**
     * @param class-string<Model> $modelClass
     * @param class-string       $dtoClass
     */
    protected function read(string $modelClass, string $dtoClass, int $id): object
    {
        $model = $modelClass::query()
            ->with(DtoMapper::relations($dtoClass))
            ->find($id);

        if ($model === null) {
            return DtoMapper::error(404, 'Запись не найдена');
        }

        return DtoMapper::toDto($model, $dtoClass);
    }

    /**
     * @param class-string<Model> $modelClass
     * @param class-string       $createDtoClass
     * @param class-string       $dtoClass
     */
    protected function create(string $modelClass, string $createDtoClass, string $dtoClass, object $dto): object
    {
        /** @var Model $model */
        $model = $modelClass::query()->create(DtoMapper::toAttributes($dto));

        return $this->read($modelClass, $dtoClass, (int) $model->getKey());
    }

    /**
     * @param class-string<Model> $modelClass
     * @param class-string       $updateDtoClass
     * @param class-string       $dtoClass
     */
    protected function update(string $modelClass, string $updateDtoClass, string $dtoClass, int $id, object $dto): object
    {
        /** @var Model|null $model */
        $model = $modelClass::query()->find($id);
        if ($model === null) {
            return DtoMapper::error(404, 'Запись не найдена');
        }

        $model->fill(DtoMapper::toAttributes($dto));
        $model->save();

        return $this->read($modelClass, $dtoClass, $id);
    }

    /**
     * @param class-string<Model> $modelClass
     */
    protected function delete(string $modelClass, int $id): NoContent204|ApiError
    {
        if ($modelClass::destroy($id) === 0) {
            return DtoMapper::error(404, 'Запись не найдена');
        }

        return new NoContent204();
    }
}
