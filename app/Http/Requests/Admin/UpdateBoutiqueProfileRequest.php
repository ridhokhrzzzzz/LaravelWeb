<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBoutiqueProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'boutique_address' => ['required', 'string', 'max:500'],
            'boutique_hours' => ['required', 'string', 'max:255'],
            'instagram_handle' => ['required', 'string', 'max:100'],
            'instagram_url' => ['required', 'url', 'max:500'],
            'google_maps_url' => ['required', 'url', 'max:500'],
            'google_maps_embed_url' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'boutique_address.required' => 'Alamat Alya wajib diisi.',
            'boutique_hours.required' => 'Jam operasional wajib diisi.',
            'instagram_handle.required' => 'Username Instagram wajib diisi.',
            'instagram_url.required' => 'Tautan Instagram wajib diisi.',
            'instagram_url.url' => 'Format tautan Instagram tidak valid.',
            'google_maps_url.required' => 'Tautan Google Maps wajib diisi.',
            'google_maps_url.url' => 'Format tautan Google Maps tidak valid.',
            'google_maps_embed_url.required' => 'URL atau kode iframe Google Maps wajib diisi.',
        ];
    }
}
