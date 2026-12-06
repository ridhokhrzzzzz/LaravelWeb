<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOwnPasswordRequest;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AccountController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {
    }

    /**
     * Show the authenticated admin's account settings page.
     */
    public function edit(): View
    {
        return view('admin.account.edit');
    }

    /**
     * Update the authenticated admin's own password.
     */
    public function updatePassword(UpdateOwnPasswordRequest $request): RedirectResponse
    {
        $this->userService->changeOwnPassword(
            $request->user(),
            $request->validated('password'),
        );

        return redirect()
            ->route('admin.account.edit')
            ->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }
}
