<?php

namespace App\Http\Requests\Admin;

class UpdatePortfolioRequest extends StorePortfolioRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['image'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'];

        return $rules;
    }
}
