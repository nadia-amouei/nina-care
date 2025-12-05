<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {
    }

    public function index(Request $request): Response
    {
        return Inertia::render('User/Index', [
            'users' => $this->userService->get($request),
        ]);
    }

    public function show(User $user) {
        return Inertia::render('User/View', [
            'user' => $user->load('address'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('User/Create');
    }

    public function store(StoreRequest $request): void
    {
        $this->userService->create($request);
    }

    public function edit(User $user): Response
    {
        return Inertia::render('User/Edit', [
            'user' => $user->load('address'),
        ]);
    }

    public function update(User $user, UpdateRequest $request): void
    {
        $this->userService->update($user, $request);
    }
}
