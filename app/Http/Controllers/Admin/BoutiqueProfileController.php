<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBoutiqueProfileRequest;
use App\Services\SettingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BoutiqueProfileController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService,
    ) {
    }

    /**
     * Show the boutique profile and location settings form.
     */
    public function edit(): View
    {
        return view('admin.boutique-profile.edit', [
            'profile' => $this->settingService->getBoutiqueProfile(),
        ]);
    }

    /**
     * Update boutique profile, operating hours, Instagram, and Google Maps settings.
     */
    public function update(UpdateBoutiqueProfileRequest $request): RedirectResponse
    {
        $this->settingService->updateBoutiqueProfile($request->validated());

        return redirect()
            ->route('admin.boutique-profile.edit')
            ->with('success', 'Profil & lokasi Alya berhasil diperbarui.');
    }
}
