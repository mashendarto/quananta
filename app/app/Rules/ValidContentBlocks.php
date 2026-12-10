<?php

namespace App\Rules;

use App\Services\Blocks\BlockRegistry;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;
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

    public function __construct(
        protected BlockRegistry $registry = new BlockRegistry,
        protected ?array $allowedTypes = null,
    ) {}

    /**
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            $this->normalized = [];

            return;
        }

        // The admin forms submit a JSON string (the block editor serializes its
        // state), but callers that already hold a decoded array are accepted
        // too so tests and future inline editors do not have to re-encode.
        if (is_array($value)) {
            $decoded = $value;
        } elseif (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $fail('Konten blok harus berupa JSON yang valid.');

                return;
            }
        } else {
            $fail('Konten blok harus berupa JSON yang valid.');

            return;
        }

        if (! is_array($decoded)) {
            $fail('Konten blok harus berupa daftar blok.');

            return;
        }

        $position = 0;
        $blocks = [];

        foreach ($decoded as $block) {
            $position++;

            if (! is_array($block)) {
                $fail('Setiap blok harus berupa objek.');

                return;
            }

            $type = $block['type'] ?? null;

            if (! is_string($type) || ! $this->registry->has($type)) {
                $fail('Tipe blok tidak dikenal.');

                return;
            }

            if ($this->allowedTypes !== null && ! in_array($type, $this->allowedTypes, true)) {
                $fail(sprintf('Blok #%d: tipe "%s" tidak tersedia di halaman ini.', $position, $type));

                return;
            }

            $data = $block['data'] ?? [];

            if (! is_array($data)) {
                $fail('Data blok harus berupa objek.');

                return;
            }

            $definition = $this->registry->getDefinition($type);

            $validator = Validator::make($data, $definition['rules']);

            if ($validator->fails()) {
                $fail(sprintf(
                    'Blok #%d (%s): %s',
                    $position,
                    $definition['label'],
                    $validator->errors()->first(),
                ));

                return;
            }

            // Keep only fields declared in the registry so hand-crafted JSON
            // cannot inject arbitrary variables into the block view scope.
            $known = array_column($definition['fields'], 'name');
            $data = array_intersect_key($data, array_flip($known));

            $blocks[] = [
                'id' => is_string($block['id'] ?? null) && $block['id'] !== ''
                    ? $block['id']
                    : (string) Str::ulid(),
                'type' => $type,
                'data' => $data,
            ];
        }

        $this->normalized = $blocks;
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
