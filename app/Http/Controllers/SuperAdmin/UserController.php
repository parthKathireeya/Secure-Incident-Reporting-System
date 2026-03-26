<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
        private UserRepositoryInterface $userRepository
    ) {}

    public function index(): View
    {
        $users = $this->userRepository->getAllUsers();
        return view('superadmin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('superadmin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->createUser($request->validated(), auth()->user());
        return redirect()->route('superadmin.users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user): View
    {
        return view('superadmin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('superadmin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->updateUser($user, $request->validated(), auth()->user());
        return redirect()->route('superadmin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->userService->deleteUser($user, auth()->user());
        return redirect()->route('superadmin.users.index')->with('success', 'User deleted successfully.');
    }

    public function block(User $user): RedirectResponse
    {
        $this->userService->blockUser($user, auth()->user());
        return back()->with('success', 'User blocked.');
    }

    public function unblock(User $user): RedirectResponse
    {
        $this->userService->unblockUser($user, auth()->user());
        return back()->with('success', 'User unblocked.');
    }
}
