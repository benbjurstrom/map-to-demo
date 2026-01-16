<?php

namespace App\Http\Requests;

use App\Data\CreateUserData;
use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @extends FormRequest<CreateUserData>
 */
class StoreUserRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:3'],
            'role' => ['required', Rule::enum(Role::class)],
        ];
    }

    /**
     * @return class-string<CreateUserData>
     */
    public function mapsTo(): string
    {
        return CreateUserData::class;
    }
}
