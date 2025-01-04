<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

interface RepositoryInterface
{
    /**
     * @var Model $model - Model instance
     */
    protected Model $model;

    /**
     * Get model instance
     */
    public function getModel(): Model;

    /**
     * Get all records
     */
    public function all(array $where, array $with, ?int $perPage = null): LengthAwarePaginator;

    /**
     * Get all records without pagination
     */
    public function allWithoutPagination(
        array $where = [], 
        array $with = [],
        string $orderBy = 'id',
        string $direction = 'asc'
    ): Collection;

    /**
     * Find a record by id or public_id
     * 
     * @throws ModelNotFoundException
     */
    public function find(int|string $id, array $with = [], bool $throwException = true): Model|null;

    /**
     * Find a record by where clause
     * 
     * @throws ModelNotFoundException
     */
    public function findOneWhere(array $where, array $with = [], bool $throwException = true): Model|null;

    /**
     * Retrieve records based on where clause
     */
    public function where(array $where, array $with = []): Collection;

    /**
     * Create a new record
     */
    public function create(array $data): Model;

    /**
     * Update a record
     */
    public function update(Model $model, array $data): bool;

    /**
     * Update or create a record
     */
    public function updateOrCreate(array $where, array $data): Model;

    /**
     * Delete a record
     */
    public function delete(Model $model): bool;
}
