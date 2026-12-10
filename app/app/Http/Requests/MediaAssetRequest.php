<?php

namespace App\Http\Requests;

use App\Support\MediaFileRules;
use Illuminate\Foundation\Http\FormRequest;

class MediaAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasAnyRole(['admin', 'editor']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return MediaFileRules::rules() + [
            'name' => ['nullable', 'string', 'max:120'],
            'alt' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return MediaFileRules::messages();
    }
}
