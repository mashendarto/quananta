<?php

namespace App\Http\Requests;

use App\Support\MediaFileRules;
use App\Support\MediaTargets;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MediaUploadRequest extends FormRequest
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
            'target' => ['required', 'string', Rule::in(array_keys(MediaTargets::all()))],
            'target_id' => ['required', 'integer'],
            'collection' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! MediaTargets::allowsCollection((string) $this->input('target'), (string) $value)) {
                        $fail('Koleksi media tidak dikenal untuk tipe konten ini.');
                    }
                },
            ],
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
