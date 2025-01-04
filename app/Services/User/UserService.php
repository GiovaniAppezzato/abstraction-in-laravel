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
}
