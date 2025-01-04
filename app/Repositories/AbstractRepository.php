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
     */
    public function find(int|string $id, array $with = [], bool $throwException = true) {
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

    public function findOneWhere(array $where, array $with = [], bool $throwException = true) {
        $model = $this->getModel()->where($where)->with($with)->first();

        throw_if(
            !$model && $throwException,
            ModelNotFoundException::class,
            'Model not found!'
        );

        return $model;
    }
}
