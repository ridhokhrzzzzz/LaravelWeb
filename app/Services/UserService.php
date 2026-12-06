<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Retrieve paginated admin and superadmin accounts.
     *
     * @return LengthAwarePaginator<int, User>
     */
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator
    {
        return User::query()
            ->orderByRaw("CASE WHEN role = 'superadmin' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Create a new employee (admin) account and log the action without storing the password.
     *
     * @param  array<string, mixed>  $data
     */
    public function createEmployee(array $data): User
    {
        return User::query()->create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Reset an employee's password and record an audit log entry without the password value.
     */
    public function resetPassword(User $targetUser, string $newPassword, User $actor): bool
    {
        if ($targetUser->isSuperadmin() && $targetUser->id !== $actor->id) {
            return false;
        }

        $targetUser->update([
            'password' => Hash::make($newPassword),
        ]);

        activity('user')
            ->causedBy($actor)
            ->performedOn($targetUser)
            ->event('password_reset')
            ->withProperties(['username' => $targetUser->username])
            ->log('Mereset kata sandi akun '.$targetUser->name);

        return true;
    }

    /**
     * Delete an employee account, preventing deletion of any superadmin or self.
     */
    public function deleteEmployee(User $targetUser, User $actor): bool
    {
        if ($targetUser->isSuperadmin() || $targetUser->id === $actor->id) {
            return false;
        }

        $targetUser->delete();

        return true;
    }

    /**
     * Update the authenticated user's own password and record an audit entry without the password.
     */
    public function changeOwnPassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        activity('user')
            ->causedBy($user)
            ->performedOn($user)
            ->event('password_changed')
            ->withProperties(['username' => $user->username])
            ->log('Mengganti kata sandi akun sendiri');
    }
}
