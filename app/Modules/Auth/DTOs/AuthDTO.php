<?php

namespace App\Modules\Auth\DTOs;

class AuthDTO
{
    public string $name;

    public function __construct(array $data)
    {
        $this->name = $data['name'] ?? '';
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
        ]);
    }
}
