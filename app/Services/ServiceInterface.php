<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\AbstractRepository;
use App\Exceptions\ValidationOnAbstractServiceException;

interface ServiceInterface
{
    protected AbstractRepository $repository;

    /**
     * Get the repository instance.
     */
    public function getRepository(): AbstractRepository;

    /**
     * Get all records.
     */
    public function all(array $where, array $with = [], ?int $perPage): LengthAwarePaginator;

    /**
     * Get all records without pagination.
     */
    public function allWithoutPagination(
        array $where = [],
        array $with = [],
        string $orderBy = 'id',
        string $direction = 'asc'
    ): Collection;

    /**
     * Find a record by id or public id.
     */
    public function find(int|string $id, array $with = []);
    
    /**
     * Override when you need to adjust data before saving.
     */
    public function beforeSave(array $params): array;

    /**
     * Override when you need to validate data for saving.
     */
    public function validateOnSave(array $params): bool;

    /**
     * Save a new record.
     * 
     * @throws ValidationOnAbstractServiceException
     */
    public function save(array $params): Model;

    /**
     * Override when you need to adjust data after saving.
     */
    public function afterSave(Model $model, array $params): Model;

    /**
     * Override when you need to adjust data for updating.
     */
    public function beforeUpdate(int|string $id, array $data): array;

    /**
     * Override when you need to validate data for updating.
     */
    public function validateOnUpdate(int|string $id, array $data): bool;

    /**
     * Update a record.
     * 
     * @throws ValidationOnAbstractServiceException
     */
    public function update(int|string $id, array $data): Model;

    /**
     * Override when you need to adjust data after updating.
     */
    public function afterUpdate(Model $model, array $data): Model;

    /**
     * Override when you need to adjust data for updating or create.
     */
    public function beforeUpdateOrCreate(array $data): array;

    /**
     * Update or create a record.
     */
    public function updateOrCreate(array $dataToCheck, array $params): Model;

    /**
     * Override when you need to adjust data after updating or create.
     */
    public function afterUpdateOrCreate(Model $model, array $params): Model;

    /**
     * Override when you need to adjust data before updating.
     */
    public function beforeDelete(int|string $id): int|string;

    /**
     * Override when you need to validate data for deleting.
     */
    public function validateOnDelete(int|string $id): bool;

    /**
     * Delete a record.
     * 
     * @throws ValidationOnAbstractServiceException
     */
    public function delete(int|string $id): void;

    /**
     * Override when you need to adjust data after deleting.
     */
    public function afterDelete(int|string $id, bool $isDeleted): void;
}
