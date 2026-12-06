<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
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
            'customer_name' => ['required', 'string', 'max:120'],
            'garment_type' => ['required', 'string', 'max:150'],
            'review' => ['required', 'string', 'max:1000'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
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
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'garment_type.required' => 'Jenis baju yang dijahit wajib diisi.',
            'review.required' => 'Ulasan singkat wajib diisi.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, WEBP, atau SVG.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ];
    }
}

