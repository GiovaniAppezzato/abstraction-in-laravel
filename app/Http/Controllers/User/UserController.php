<?php

namespace App\Http\Controllers\User;

use App\Services\User\UserService;
use App\Http\Controllers\AbstractController;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;

class UserController extends AbstractController
{
    protected $storeFormRequest = StoreUserRequest::class;
    protected $updateFormRequest = UpdateUserRequest::class;

    public function __construct(UserService $service) {
        $this->service = $service;
    }
}
