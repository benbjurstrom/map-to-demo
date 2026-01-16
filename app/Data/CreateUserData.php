<?php

namespace App\Data;

use App\Enums\Role;

class CreateUserData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public Role $role,
    ) {}
}
