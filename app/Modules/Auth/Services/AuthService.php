<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\DTOs\AuthDTO;
use App\Modules\Auth\Repositories\AuthRepositoryInterface;

class AuthService
{
    protected AuthRepositoryInterface $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function getAllAuths()
    {
        return $this->authRepository->all();
    }

    public function getAuthById(int $id)
    {
        return $this->authRepository->find($id);
    }

    public function createAuth(AuthDTO $authDTO)
    {
        return $this->authRepository->create($authDTO->toArray());
    }

    public function updateAuth(int $id, AuthDTO $authDTO)
    {
        return $this->authRepository->update($id, $authDTO->toArray());
    }

    public function deleteAuth(int $id)
    {
        return $this->authRepository->delete($id);
    }
}
