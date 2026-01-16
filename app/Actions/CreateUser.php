<?php

namespace App\Actions;

use App\Data\CreateUserData;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUser
{
    public function handle(CreateUserData $data): User
    {
        return User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => Hash::make($data->password),
            'role' => $data->role,
        ]);
    }
}
