<?php

namespace App\Rules;

use App\Models\Page;
use App\Support\MainMenu;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

/**
 * Validates the JSON payload posted by the main-menu editor.
 *
 * The editor works client-side and serializes its whole state into one hidden
 * field, so everything the header will later trust — labels, link targets,
 * child lists, ids — is re-checked here. Targets are restricted to the routes
 * the site actually exposes, existing CMS pages, or URLs starting with a known
 * scheme; `javascript:` and friends never reach the database.
 */
class ValidMainMenu implements ValidationRule
{
    /**
     * Decoded and normalized items, populated on successful validation.
     *
     * @var list<array<string, mixed>>|null
     */
    protected ?array $normalized = null;

    /**
     * @param  Closure(string): mixed  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            $this->normalized = [];

            return;
        }

        if (is_array($value)) {
            $decoded = $value;
        } elseif (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $fail('Menu harus berupa JSON yang valid.');

                return;
            }
        } else {
            $fail('Menu harus berupa JSON yang valid.');

            return;
        }

        if (! is_array($decoded) || ! array_is_list($decoded)) {
            $fail('Menu harus berupa daftar item.');

            return;
        }

        if (count($decoded) > MainMenu::MAX_ITEMS) {
            $fail('Menu utama maksimal '.MainMenu::MAX_ITEMS.' item.');

            return;
        }

        $items = [];
        $seen = [];

        foreach ($decoded as $position => $raw) {
            $prefix = 'Item #'.($position + 1);

            if (! is_array($raw)) {
                $fail($prefix.': setiap item harus berupa objek.');

                return;
            }

            $item = $this->normalizeItem($raw, $prefix, false, $fail, $seen);

            if ($item === null) {
                return;
            }

            $items[] = $item;
        }

        $this->normalized = $items;
    }

    /**
     * @param  Closure(string): mixed  $fail
     * @param  array<string, true>  $seen
     * @return array<string, mixed>|null
     */
    private function normalizeItem(array $raw, string $prefix, bool $isChild, Closure $fail, array &$seen): ?array
    {
        $labels = $raw['label'] ?? null;

        if (! is_array($labels)) {
            $fail($prefix.': label wajib diisi.');

            return null;
        }

        $labelId = is_string($labels['id'] ?? null) ? trim($labels['id']) : '';
        $labelEn = is_string($labels['en'] ?? null) ? trim($labels['en']) : '';

        if ($labelId === '') {
            $fail($prefix.': label Bahasa Indonesia wajib diisi.');

            return null;
        }

        if (mb_strlen($labelId) > MainMenu::MAX_LABEL || mb_strlen($labelEn) > MainMenu::MAX_LABEL) {
            $fail($prefix.': label maksimal '.MainMenu::MAX_LABEL.' karakter.');

            return null;
        }

        $type = $raw['type'] ?? null;

        if (! is_string($type) || ! in_array($type, MainMenu::TYPES, true)) {
            $fail($prefix.': jenis tautan tidak dikenal.');

            return null;
        }

        if ($isChild && $type === MainMenu::AUTO_SERVICES) {
            $fail($prefix.': sub-menu harus tautan biasa, bukan daftar layanan otomatis.');

            return null;
        }

        $target = is_string($raw['target'] ?? null) ? trim($raw['target']) : '';

        if ($type === 'route' && ! array_key_exists($target, MainMenu::ROUTES)) {
            $fail($prefix.': tautan situs yang dipilih tidak dikenal.');

            return null;
        }

        if ($type === 'page') {
            $exists = $target !== ''
                && mb_strlen($target) <= 191
                && Page::query()->where('slug', $target)->exists();

            if (! $exists) {
                $fail($prefix.': halaman yang dipilih tidak ditemukan.');

                return null;
            }
        }

        if ($type === 'url') {
            $safe = $target !== ''
                && mb_strlen($target) <= MainMenu::MAX_URL
                && preg_match('~^(https?://|/|mailto:|tel:)~i', $target) === 1;

            if (! $safe) {
                $fail($prefix.': URL harus diawali http(s)://, /, mailto:, atau tel:.');

                return null;
            }
        }

        if ($type === MainMenu::AUTO_SERVICES) {
            $target = MainMenu::AUTO_SERVICES;
        }

        $itemId = is_string($raw['id'] ?? null) && preg_match('/^[A-Za-z0-9_-]{1,64}$/', $raw['id']) === 1
            ? $raw['id']
            : (string) Str::uuid();

        if (isset($seen[$itemId])) {
            $itemId = (string) Str::uuid();
        }

        $seen[$itemId] = true;

        $label = ['id' => $labelId];

        if ($labelEn !== '') {
            $label['en'] = $labelEn;
        }

        $children = [];

        if (! $isChild && $type !== MainMenu::AUTO_SERVICES) {
            $rawChildren = $raw['children'] ?? [];

            if (! is_array($rawChildren) || ! array_is_list($rawChildren)) {
                $fail($prefix.': sub-menu harus berupa daftar.');

                return null;
            }

            if (count($rawChildren) > MainMenu::MAX_CHILDREN) {
                $fail($prefix.': sub-menu maksimal '.MainMenu::MAX_CHILDREN.' item.');

                return null;
            }

            foreach ($rawChildren as $index => $child) {
                $childPrefix = sprintf('Sub-menu #%d dari %s', $index + 1, strtolower($prefix));

                if (! is_array($child)) {
                    $fail($childPrefix.': setiap sub-menu harus berupa objek.');

                    return null;
                }

                $childItem = $this->normalizeItem($child, $childPrefix, true, $fail, $seen);

                if ($childItem === null) {
                    return null;
                }

                $children[] = $childItem;
            }
        }

        return [
            'id' => $itemId,
            'label' => $label,
            'type' => $type,
            'target' => $target,
            'emphasis' => $isChild && ! empty($raw['emphasis']),
            'children' => $children,
        ];
    }

    /**
     * Normalized items ready for storage, or null when validation failed.
     *
     * @return list<array<string, mixed>>|null
     */
    public function normalized(): ?array
    {
        return $this->normalized;
    }
}
