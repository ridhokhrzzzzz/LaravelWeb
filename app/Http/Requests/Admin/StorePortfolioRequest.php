<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePortfolioRequest extends FormRequest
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
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'fabric_type' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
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
            'category_id.required' => 'Silakan pilih kategori busana.',
            'title.required' => 'Judul karya wajib diisi.',
            'fabric_type.required' => 'Jenis kain wajib diisi.',
            'description.required' => 'Deskripsi karya wajib diisi.',
            'image.required' => 'Foto hasil jahitan wajib diunggah.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, WEBP, atau SVG.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ];
    }
}
