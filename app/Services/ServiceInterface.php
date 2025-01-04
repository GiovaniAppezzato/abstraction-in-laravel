<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\RepositoryInterface;

interface ServiceInterface
{
    public function getRepository(): RepositoryInterface;

    public function all(array $where, array $with = [], ?int $perPage): LengthAwarePaginator;

    public function allWithoutPagination(
        array $where = [],
        array $with = [],
        string $orderBy = 'id',
        string $direction = 'asc'
    ): Collection;

    public function find(int|string $id, array $with = []);
}
