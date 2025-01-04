<?php

namespace App\Services\User;

use Illuminate\Support\Facades\Hash;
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
        $params['password'] = Hash::make($params['password']);

        return $params;
    }
}
