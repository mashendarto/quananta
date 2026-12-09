<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Switches for the two unverified proof points in the Home hero.
 *
 * Quananta is a new firm, so "Rp 2T+", "92% approval" and a list of partner
 * banks are claims we cannot publish before the client signs them off. They
 * default to off and only render when an editor turns them on.
 *
 * Turning a switch off never deletes the claim: the string stays in config /
 * lang, the row stays in `settings`, and the block simply leaves the rendered
 * page. Copy edits therefore do not require retyping anything here.
 */
final class HomeHeroSettings
{
    /** @var list<string> */
    public const METRICS = [
        'structured_financing',
        'bank_institutions',
        'approval_rate',
    ];

    /** @var list<string> */
    public const PARTNER_BANKS = [
        'bank_mandiri',
        'bank_bca',
        'bank_bni',
        'bank_cimb_niaga',
        'maybank',
    ];

    public const PARTNERS = 'partners';

    private const PREFIX = 'home.hero.';

    public static function metricKey(string $metric): string
    {
        return self::PREFIX.'metric.'.$metric;
    }

    public static function partnersKey(): string
    {
        return self::PREFIX.self::PARTNERS;
    }

    /**
     * Every switch, defaults included. Missing rows read as false, which is
     * what makes a fresh install claim-free without a seeding step.
     *
     * @return array<string, bool>
     */
    public static function current(): array
    {
        $stored = Setting::query()
            ->whereIn('key', self::keys())
            ->pluck('value', 'key');

        $state = [];

        foreach (self::keys() as $key) {
            $state[$key] = filter_var($stored->get($key), FILTER_VALIDATE_BOOLEAN);
        }

        return $state;
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return [
            ...array_map(self::metricKey(...), self::METRICS),
            self::partnersKey(),
        ];
    }

    /**
     * Persist every known switch, so the admin form always mirrors the stored
     * state and a key can never be left at a stale value.
     *
     * @param  array<string, mixed>  $input  Admin payload keyed by setting key.
     */
    public static function save(array $input): void
    {
        foreach (self::keys() as $key) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => ! empty($input[$key]) ? '1' : '0'],
            );
        }
    }

    /**
     * Admin labels for the three metric switches.
     *
     * @return array<string, array{group: string, value: string, label: string, description: string}>
     */
    public static function metricItems(): array
    {
        $items = [];

        foreach (self::METRICS as $metric) {
            $items[self::metricKey($metric)] = [
                'group' => 'Metrik hero',
                'value' => (string) config('site.metrics.'.$metric),
                'label' => (string) __('site.metrics.'.$metric),
                'description' => 'Angka dan label yang tampil sebagai bukti kapabilitas di hero.',
            ];
        }

        return $items;
    }

    /**
     * @return array{key: string, group: string, label: string, names: list<string>, description: string}
     */
    public static function partnerItem(): array
    {
        return [
            'key' => self::partnersKey(),
            'group' => 'Bukti sosial',
            'label' => (string) __('site.partners.subtitle'),
            'names' => array_map(
                fn (string $bank): string => (string) __('site.partners.'.$bank),
                self::PARTNER_BANKS,
            ),
            'description' => 'Judul strip dan lima nama bank mitra di bawah tombol hero.',
        ];
    }
}
