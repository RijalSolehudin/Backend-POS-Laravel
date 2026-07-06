<?php

namespace App\Modules\Auth\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Modules\Auth\Models\Auth;

class AuthRepository extends BaseRepository implements AuthRepositoryInterface
{
    public function __construct(Auth $model)
    {
        parent::__construct($model);
    }

    public function create(array $data)
    {
        return Auth::create($data);
    }

    public function findByEmail($email)
    {
        return Auth::where('email', $email)->first();
    }
}
