<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLogoRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;

class LogoController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService,
    ) {
    }

    /**
     * Upload and activate a new custom site logo.
     */
    public function update(UpdateLogoRequest $request): RedirectResponse
    {
        $this->settingService->updateLogo($request->file('logo'));

        return back()->with('success', 'Logo website berhasil diperbarui.');
    }

    /**
     * Remove the custom site logo and revert to the default logo.
     */
    public function destroy(): RedirectResponse
    {
        $this->settingService->deleteLogo();

        return back()->with('success', 'Logo dikembalikan ke logo default.');
    }
}
