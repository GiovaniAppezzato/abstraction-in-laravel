<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

abstract class AbstractRepository implements RepositoryInterface
{
    /**
     * @var Model $model - Model instance
     */
    protected Model $model;
    
    /**
     * Get model instance
     */
    public function getModel(): Model
    {
        return $this->model;
    }

    /**
     * Get all records
     */
    public function all(
        array $where, 
        array $with, 
        ?int $perPage = null
    ): LengthAwarePaginator {
        return $this->getModel()->where($where)->with($with)->paginate($perPage);
    }

    /**
     * Get all records without pagination
     */
    public function allWithoutPagination(
        array $where = [], 
        array $with = [],
        string $orderBy = 'id',
        string $direction = 'asc'
    ): Collection {
        return $this->getModel()->where($where)->with($with)->orderBy($orderBy, $direction)->get();
    }

    /**
     * Find a record by id or public_id
     * 
     * @throws ModelNotFoundException
     */
    public function find(int|string $id, array $with = [], bool $throwException = true): Model|null 
    {
        if(is_numeric($id)) {
            $model = $this->getModel()->with($with)->find($id);
        } else {
            $model = $this->findOneWhere(['public_id' => $id], $with, throwException: false);
        }

        throw_if(
            !$model && $throwException,
            ModelNotFoundException::class,
            'Model not found!'
        );

        return $model;
    }

    /**
     * Find a record by where clause
     * 
     * @throws ModelNotFoundException
     */
    public function findOneWhere(array $where, array $with = [], bool $throwException = true): Model|null 
    {
        $model = $this->getModel()->where($where)->with($with)->first();

        throw_if(
            !$model && $throwException,
            ModelNotFoundException::class,
            'Model not found!'
        );

        return $model;
    }

    /**
     * Retrieve records based on where clause
     */
    public function where(array $where, array $with = []): Collection
    {
        return $this->getModel()->where($where)->with($with)->get();
    }

    /**
     * Create a new record
     */
    public function create(array $data): Model 
    {
        return $this->getModel()->create($data);
    }

    /**
     * Update a record
     */
    public function update(Model $model, array $data): bool
    {
        return $model->fill($data)->save();
    }

    /**
     * Update or create a record
     */
    public function updateOrCreate(array $dataToCheck, array $params): Model
    {
        return $this->getModel()->updateOrCreate($dataToCheck, $params);
    }

    /**
     * Delete a record
     */
    public function delete(Model $model): bool
    {
        return $model->delete();
    }
}
