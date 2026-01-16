<?php

namespace App\Data;

use App\Enums\Role;
use Carbon\Carbon;
use Illuminate\Support\Mapping\Traits\AsArrayable;
use Illuminate\Support\Mapping\Traits\MapFromSnakeCase;

class UserData
{
    use AsArrayable;
    use MapFromSnakeCase;

    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public Role $role,
        public ?Carbon $emailVerifiedAt,
        public Carbon $createdAt,
        public Carbon $updatedAt,
    ) {}
}
