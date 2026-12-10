<?php

namespace App\Support;

/**
 * Validation shared by every image upload (content collections and the
 * reusable media library).
 *
 * The checks are deliberately paranoid: the file is verified by detected MIME
 * type *and* by extension, because a PHP script renamed to .png passes an
 * extension check and an SVG passes an image check while carrying script.
 * SVG is excluded on purpose: it is a valid image and a well-known stored-XSS
 * vector once served from the same origin.
 */
class MediaFileRules
{
    /**
     * @return array<string, array<int, string>>
     */
    public static function rules(): array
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
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(): array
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
