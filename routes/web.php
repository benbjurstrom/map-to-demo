<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $fake = User::factory()->make();

    return Inertia::render('welcome', [
        'defaults' => [
            'name' => $fake->name,
            'email' => $fake->email,
            'password' => 'password',
            'role' => 'user',
        ],
    ]);
})->name('home');

Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
