<?php

namespace App\Services\User;

use App\Services\AbstractService;
use App\Repositories\User\UserRepository;

class UserService extends AbstractService
{
    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    public function beforeSave(array $params): array
    {
        $params['password'] = bcrypt($params['password']);

        return $params;
    }

    public function validateOnSave(array $params): bool
    {
        return false;
    }
}
