<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

abstract class AbstractRepository implements RepositoryInterface
{
    protected Model $model;
    
    public function getModel(): Model
    {
        return $this->model;
    }

    public function all(
        array $where, 
        array $with, 
        ?int $perPage = null
    ): LengthAwarePaginator {
        return $this->getModel()->where($where)->with($with)->paginate($perPage);
    }

    public function allWithoutPagination(
        array $where = [], 
        array $with = [],
        string $orderBy = 'id',
        string $direction = 'asc'
    ): Collection {
        return $this->getModel()->where($where)->with($with)->orderBy($orderBy, $direction)->get();
    }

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

    public function where(array $where, array $with = []): Collection
    {
        return $this->getModel()->where($where)->with($with)->get();
    }

    public function create(array $data): Model 
    {
        return $this->getModel()->create($data);
    }

    public function update(Model $model, array $data): bool
    {
        return $model->fill($data)->save();
    }

    public function updateOrCreate(array $dataToCheck, array $params): Model
    {
        return $this->getModel()->updateOrCreate($dataToCheck, $params);
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }
}
