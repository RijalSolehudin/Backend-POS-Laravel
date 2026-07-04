<?php

namespace App\Modules\User\DTOs;

class UserDTO
{
    public string $name;
    public string $email;
    public ?string $password;

    public function __construct(array $data)
    {
        $this->name = $data['name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->password = $data['password'] ?? null;
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password ? bcrypt($this->password) : null,
        ]);
    }
}
