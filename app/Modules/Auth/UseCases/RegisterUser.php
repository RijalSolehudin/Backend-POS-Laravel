<?php

namespace App\Modules\Auth\UseCases;

use App\Modules\Auth\Repositories\AuthRepositoryInterface;
use App\Modules\Auth\DTOs\RegisterDTO;
use Exception;

class RegisterUser
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected AuthRepositoryInterface $authRepositoryInterface

    ) {
    }

    public function execute(RegisterDTO $registerDTO): array
    {
        if ($this->authRepositoryInterface->findByEmail($registerDTO->email)) {
            throw new Exception('Email already exists');
        }

        $user = $this->authRepositoryInterface->create($registerDTO->toArray());

        return [
            'user' => $user,

        ];
    }
}
