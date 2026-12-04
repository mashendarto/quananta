<?php

namespace App\Rules;

use App\Services\Blocks\BlockRegistry;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Validates a content_blocks JSON payload: a JSON-encoded array of blocks,
 * each with a known `type` and an array `data` payload.
 */
class ValidContentBlocks implements ValidationRule
{
    /**
     * Decoded and normalized blocks, populated on successful validation.
     *
     * @var array<int, array{type: string, data: array<string, mixed>}>|null
     */
    protected ?array $normalized = null;

    public function __construct(protected BlockRegistry $registry = new BlockRegistry) {}

    /**
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            $this->normalized = [];

            return;
        }

        if (! is_string($value)) {
            $fail('Konten blok harus berupa JSON yang valid.');

            return;
        }

        $decoded = json_decode($value, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $fail('Konten blok harus berupa JSON yang valid.');

            return;
        }

        if (! is_array($decoded)) {
            $fail('Konten blok harus berupa daftar blok.');

            return;
        }

        foreach ($decoded as $block) {
            if (! is_array($block)) {
                $fail('Setiap blok harus berupa objek.');

                return;
            }

            $type = $block['type'] ?? null;

            if (! is_string($type) || ! $this->registry->has($type)) {
                $fail('Tipe blok tidak dikenal.');

                return;
            }

            $data = $block['data'] ?? [];

            if (! is_array($data)) {
                $fail('Data blok harus berupa objek.');

                return;
            }

            $this->normalized[] = [
                'id' => is_string($block['id'] ?? null) && $block['id'] !== ''
                    ? $block['id']
                    : (string) Str::ulid(),
                'type' => $type,
                'data' => $data,
            ];
        }
    }

    /**
     * Normalized blocks ready for storage, or null when validation never ran/failed.
     *
     * @return array<int, array{type: string, data: array<string, mixed>}>|null
     */
    public function normalized(): ?array
    {
        return $this->normalized;
    }
}
