<?php

use Cosmos\User\UI\Http\Controllers\RolesController;
use Cosmos\User\UI\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::middleware('acl:Cosmos_User::users_manage')->group(function () {
    Route::resource('users', UsersController::class)->except('show')->parameters(['users' => 'user']);
});

Route::middleware('acl:Cosmos_User::roles_manage')->group(function () {
    Route::resource('roles', RolesController::class)->except('show')->parameters(['roles' => 'role']);
});
