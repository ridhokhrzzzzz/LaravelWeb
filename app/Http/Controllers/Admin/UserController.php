<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResetUserPasswordRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {
    }

    /**
     * Display the employee and owner account management page.
     */
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => $this->userService->getAllUsers(),
        ]);
    }

    /**
     * Store a newly created employee (admin) account.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->createEmployee($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pegawai baru berhasil ditambahkan.');
    }

    /**
     * Reset an employee's password.
     */
    public function resetPassword(ResetUserPasswordRequest $request, User $user): RedirectResponse
    {
        if (! $this->userService->resetPassword($user, $request->validated('password'), $request->user())) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Tidak diizinkan mereset kata sandi akun pemilik lain.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Kata sandi akun '.$user->name.' berhasil direset.');
    }

    /**
     * Delete an employee account (superadmin accounts cannot be deleted).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if (! $this->userService->deleteEmployee($user, $request->user())) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun Pemilik (Superadmin) atau akun Anda sendiri tidak dapat dihapus.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pegawai berhasil dihapus.');
    }
}
