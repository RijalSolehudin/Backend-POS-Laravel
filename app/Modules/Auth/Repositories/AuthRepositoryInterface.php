<?php

namespace App\Modules\Auth\Repositories;

use App\Core\Repositories\BaseRepositoryInterface;

interface AuthRepositoryInterface extends BaseRepositoryInterface
{
    // 
    public function findByEmail(string $email);
    public function create(array $data);

}
