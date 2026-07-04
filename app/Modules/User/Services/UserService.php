<?php

namespace App\Modules\User\Services;

use App\Modules\User\DTOs\UserDTO;
use App\Modules\User\Repositories\UserRepositoryInterface;

class UserService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers()
    {
        return $this->userRepository->all();
    }

    public function getUserById(int $id)
    {
        return $this->userRepository->find($id);
    }

    public function createUser(UserDTO $userDTO)
    {
        return $this->userRepository->create($userDTO->toArray());
    }

    public function updateUser(int $id, UserDTO $userDTO)
    {
        return $this->userRepository->update($id, $userDTO->toArray());
    }

    public function deleteUser(int $id)
    {
        return $this->userRepository->delete($id);
    }
}
