<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Identity\CreateUserByAdminAction;
use App\Actions\Identity\DeleteUserByAdminAction;
use App\Actions\Identity\UpdateUserByAdminAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Queries\Identity\AdminUserIndexQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request, AdminUserIndexQuery $query): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim((string) $request->query('search', ''));
        $role = trim((string) $request->query('role', ''));

        return view('users.index', [
            'users' => $query->execute($search, $role),
            'search' => $search,
            'role' => $role,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('users.create');
    }

    public function store(StoreUserRequest $request, CreateUserByAdminAction $action): RedirectResponse
    {
        $action->handle($request->toData());

        return to_route('users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        Gate::authorize('view', $user);

        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user, UpdateUserByAdminAction $action): RedirectResponse
    {
        $action->handle($user, $request->toData(), $request->user());

        return to_route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user, DeleteUserByAdminAction $action): RedirectResponse
    {
        $result = $action->handle($user, $request->user());

        return to_route('users.index')->with(
            $result['deleted'] ? 'success' : 'error',
            $result['message']
        );
    }
}
