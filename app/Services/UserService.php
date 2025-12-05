<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function get(Request $request): LengthAwarePaginator
    {
        return User::when($request->filled('id'), fn($q) => $q->where('id', $request->integer('id')))
            ->when($request->filled('first_name'), fn($q) => $q->where('first_name', $request->get('first_name')))
            ->when($request->filled('last_name'), fn($q) => $q->where('last_name', $request->get('last_name')))
            ->when($request->filled('email'), fn($q) => $q->where('email', $request->get('email')))
            ->oldest('id')
            ->paginate(10)
            ->withQueryString();
    }

    public function create(StoreRequest $request): void
    {
        $validated = $request->validated();
        DB::transaction(function () use ($validated): void {
            User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
            ])->address()
                ->create([
                    'country' => $validated['country'],
                    'city' => $validated['city'],
                    'post_code' => $validated['post_code'],
                    'street' => $validated['street'],
                ]);
        });
    }

    public function update(User $user, UpdateRequest $request): void
    {
        $validated = $request->validated();
        DB::transaction(function () use ($user, $validated): void {
            $user->update([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
            ]);
            $user->address()->update([
                'country' => $validated['country'],
                'city' => $validated['city'],
                'post_code' => $validated['post_code'],
                'street' => $validated['street'],
            ]);
        });
    }

}