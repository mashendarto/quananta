<?php

namespace App\Http\Requests;

use App\Support\MediaTargets;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Upload validation is deliberately paranoid: the file is checked by detected
 * MIME type *and* by extension, because a PHP script renamed to .png passes an
 * extension check and an SVG passes an image check while carrying script.
 *
 * SVG is excluded on purpose. It is a valid image format and a well-known
 * stored-XSS vector once served from the same origin.
 */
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
        return [
            'file' => [
                'required',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp',
                'extensions:jpg,jpeg,png,webp',
                'max:5120',
                // 16 MP ceiling: big enough for any web asset, small enough that
                // decoding it cannot exhaust the worker's memory.
                'dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000',
            ],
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
        return [
            'file.required' => 'Pilih berkas gambar terlebih dahulu.',
            'file.mimetypes' => 'Berkas harus berupa gambar JPEG, PNG, atau WebP.',
            'file.extensions' => 'Ekstensi berkas harus .jpg, .jpeg, .png, atau .webp.',
            'file.max' => 'Ukuran gambar maksimal 5 MB.',
            'file.dimensions' => 'Dimensi gambar harus antara 200×200 dan 4000×4000 piksel.',
        ];
    }
}
