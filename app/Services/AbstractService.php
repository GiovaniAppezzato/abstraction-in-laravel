<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\AbstractRepository;
use App\Exceptions\ValidationOnAbstractServiceException;

abstract class AbstractService implements ServiceInterface
{
    protected AbstractRepository $repository;

    public function getRepository(): AbstractRepository
    {
        return $this->repository;
    }

    public function all(array $where, array $with = [], ?int $perPage): LengthAwarePaginator
    {
        $where = $this->cleanParams($where, ['page', 'per_page', 'with']);

        return $this->getRepository()->all($where, $with, $perPage);
    }

    public function allWithoutPagination(
        array $where = [],
        array $with = [],
        string $orderBy = 'id',
        string $direction = 'asc'
    ): Collection {
        $where = $this->cleanParams($where, ['with', 'order_by', 'direction']);

        return $this->getRepository()->allWithoutPagination($where, $with, $orderBy, $direction);
    }

    public function find(int|string $id, array $with = []): Model|null
    {
        return $this->getRepository()->find($id, $with);
    }

    /**
     * Override when you need to adjust data before saving.
     */
    public function beforeSave(array $params): array
    {
        return $params;
    }

    /**
     * Override when you need to validate data for saving.
     */
    public function validateOnSave(array $params): bool
    {
        return true;
    }

    /**
     * Save a new record.
     * 
     * @throws \Exception
     */
    public function save(array $data): Model
    {
        $data = $this->beforeSave($data);

        throw_if(
            !$this->validateOnSave($data),
            ValidationOnAbstractServiceException::class,
            'Validation failed on insert!'
        );

        $model = $this->getRepository()->create($data);

        return $this->afterSave($model, $data);
    }

    /**
     * Override when you need to adjust data after saving.
     */
    public function afterSave(Model $model, array $params): Model
    {
        return $model;
    }

    /**
     * Override when you need to adjust data for updating.
     */
    public function beforeUpdate(int|string $id, array $data): array
    {
        return $data;
    }

    /**
     * Override when you need to validate data for updating.
     */
    public function validateOnUpdate(int|string $id, array $data): bool
    {
        return true;
    }

    /**
     * Update a record.
     * 
     * @throws \Exception
     */
    public function update(int|string $id, array $data): Model
    {
        $data = $this->beforeUpdate($id, $data);

        throw_if(
            !$this->validateOnUpdate($id, $data),
            ValidationOnAbstractServiceException::class,
            'Validation failed on update!'
        );

        $model = $this->getRepository()->find($id);
        
        $this->getRepository()->update($model, $data);

        $model->refresh();

        return $this->afterUpdate($model, $data);
    }

    /**
     * Override when you need to adjust data after updating.
     */
    public function afterUpdate(Model $model, array $params): Model
    {
        return $model;
    }

    /**
     * Override when you need to adjust data for updating or create.
     */
    public function beforeUpdateOrCreate(array $data): array
    {
        return $data;
    }

    /**
     * Update or create a record.
     */
    public function updateOrCreate(array $dataToCheck, array $params): Model
    {
        $params = $this->beforeUpdateOrCreate($params);

        $model = $this->getRepository()->updateOrCreate($dataToCheck, $params);

        return $this->afterUpdateOrCreate($model, $params);
    }

    /**
     * Override when you need to adjust data after updating or create.
     */
    public function afterUpdateOrCreate(Model $model, array $params): Model
    {
        return $model;
    }

    /**
     * Override when you need to adjust data before updating.
     */
    public function beforeDelete(int|string $id): int|string
    {
        return $id;
    }

    /**
     * Override when you need to validate data for deleting.
     */
    public function validateOnDelete(int|string $id): bool
    {
        return true;
    }

    /**
     * Delete a record.
     * 
     * @throws \Exception
     */
    public function delete(int|string $id): void
    {
        $id = $this->beforeDelete($id);

        throw_if(
            !$this->validateOnDelete($id),
            ValidationOnAbstractServiceException::class,
            'Validation failed on delete!'
        );

        $model = $this->getRepository()->find($id);

        $isDeleted = $this->getRepository()->delete($model);

        $this->afterDelete($id, $isDeleted);
    }

    /**
     * Override when you need to adjust data after deleting.
     */
    public function afterDelete(int|string $id, bool $isDeleted): void
    {
        //
    }

    private function cleanParams(array $params, $keys = []): array
    {
        return array_diff_key($params, array_flip($keys));
    }
}
