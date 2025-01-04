<?php

namespace App\Services;

use Illuminate\Support\Collection;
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

    public function find(int|string $id, array $with = [])
    {
        return $this->getRepository()->find($id, $with);
    }

    private function cleanParams(array $params, $keys = []): array
    {
        return array_diff_key($params, array_flip($keys));
    }
}
