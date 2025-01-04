<?php

namespace App\Services\User;

use Illuminate\Database\Eloquent\Model;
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

    public function afterUpdate(Model $model, array $params): Model
    {
        return $model;
    }
}
