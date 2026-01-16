<?php

namespace App\Http\Controllers;

use App\Actions\CreateUser;
use App\Data\UserData;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Mapping\ObjectMapper;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function show(User $user): Response
    {
        $data = app(ObjectMapper::class)->map(
            $user->toArray(),
            UserData::class,
        );

        return Inertia::render('users/show', [
            'user' => $data,
        ]);
    }

    public function store(StoreUserRequest $request, CreateUser $action): RedirectResponse
    {
        $data = $request->mapped();
        $user = $action->handle($data);

        return to_route('users.show', $user);
    }
}
