<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\AbstractRepository;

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

    public function save(array $data): Model
    {
        $data = $this->beforeSave($data);

        throw_if(
            !$this->validateOnSave($data),
            \Exception::class,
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

    private function cleanParams(array $params, $keys = []): array
    {
        return array_diff_key($params, array_flip($keys));
    }
}
