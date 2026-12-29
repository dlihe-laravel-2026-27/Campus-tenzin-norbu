<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClubRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('name'))
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255'],
            'slug' => [
                'required',
                Rule::unique('clubs', 'slug')->ignore($this->route('club'))
            ],
            'description' => ['nullable'],
        ];
    }
}