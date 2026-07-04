<?php

namespace App\Modules\User\Repositories;

use App\Core\Repositories\BaseRepositoryInterface;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    // Define specific methods for User repository here
    public function findByEmail(string $email);
}
