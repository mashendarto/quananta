<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Placeholder privacy and terms pages.
 *
 * The approved footer links to both. Until legal counsel supplies the final
 * text, every section body stays the literal [ISI OLEH PENASIHAT HUKUM]
 * placeholder so nobody mistakes it for finished policy. Replace the block
 * text in the admin, not this seeder.
 *
 * The structure is fixed: one heading block (level 2) followed by one text
 * block per section. The public view numbers those pairs and builds the table
 * of contents from them, so adding or reordering sections in the admin keeps
 * the index honest.
 *
 * Run with:
 *   php artisan db:seed --class=LegalPageSeeder
 */
class LegalPageSeeder extends Seeder
{
    private const PLACEHOLDER = '[ISI OLEH PENASIHAT HUKUM]';

    /**
     * @var array<string, array{id: array{title: string, meta: string, excerpt: string, sections: list<string>}, en: array{title: string, meta: string, excerpt: string, sections: list<string>}, sort: int}>
     */
    private const PAGES = [
        'privacy' => [
            'id' => [
                'title' => 'Kebijakan Privasi',
                'meta' => 'Kebijakan Privasi Quananta.',
                'excerpt' => '[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]',
                'sections' => [
                    'Ruang Lingkup',
                    'Informasi yang Kami Kumpulkan',
                    'Dasar dan Tujuan Pemrosesan',
                    'Retensi Data',
                    'Hak Anda sebagai Subjek Data',
                    'Cookie dan Analitik',
                    'Perubahan Kebijakan',
                    'Hubungi Kami',
                ],
            ],
            'en' => [
                'title' => 'Privacy Policy',
                'meta' => 'Quananta privacy policy.',
                'excerpt' => '[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]',
                'sections' => [
                    'Scope',
                    'Information We Collect',
                    'Basis and Purpose of Processing',
                    'Data Retention',
                    'Your Rights as a Data Subject',
                    'Cookies and Analytics',
                    'Changes to This Policy',
                    'Contact Us',
                ],
            ],
            'sort' => 2,
        ],
        'terms' => [
            'id' => [
                'title' => 'Syarat & Ketentuan',
                'meta' => 'Syarat dan ketentuan penggunaan situs Quananta.',
                'excerpt' => '[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]',
                'sections' => [
                    'Ruang Lingkup',
                    'Penggunaan Situs',
                    'Hak Kekayaan Intelektual',
                    'Batasan Tanggung Jawab',
                    'Tautan Pihak Ketiga',
                    'Hukum yang Berlaku',
                    'Perubahan Ketentuan',
                    'Hubungi Kami',
                ],
            ],
            'en' => [
                'title' => 'Terms & Conditions',
                'meta' => 'Terms and conditions for using the Quananta website.',
                'excerpt' => '[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]',
                'sections' => [
                    'Scope',
                    'Use of the Site',
                    'Intellectual Property Rights',
                    'Limitation of Liability',
                    'Third-Party Links',
                    'Governing Law',
                    'Changes to These Terms',
                    'Contact Us',
                ],
            ],
            'sort' => 3,
        ],
    ];

    public function run(): void
    {
        $authorId = User::query()->value('id');

        if ($authorId === null) {
            $this->command?->warn('LegalPageSeeder: no user found, skipping.');

            return;
        }

        foreach (self::PAGES as $slug => $locales) {
            $title = [
                'id' => $locales['id']['title'],
                'en' => $locales['en']['title'],
            ];

            // firstOrCreate, not updateOrCreate: rerunning the seeder after legal
            // counsel fills the placeholder must never wipe the final text.
            $page = Page::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'excerpt' => [
                        'id' => $locales['id']['excerpt'],
                        'en' => $locales['en']['excerpt'],
                    ],
                    'content_blocks' => [
                        'id' => $this->blocks($locales['id']['sections']),
                        'en' => $this->blocks($locales['en']['sections']),
                    ],
                    'meta_title' => $title,
                    'meta_description' => [
                        'id' => $locales['id']['meta'],
                        'en' => $locales['en']['meta'],
                    ],
                    'status' => Status::ACTIVE,
                    'sort_order' => $locales['sort'],
                    'published_at' => now(),
                    'author_id' => $authorId,
                ]
            );

            if (! $page->wasRecentlyCreated) {
                $this->upgradeLegacyPlaceholder($page, $locales);
            }
        }
    }

    /**
     * The first seeder version wrote one long placeholder paragraph with no
     * sections. Upgrade those untouched rows to the numbered outline so an
     * existing install gets the approved template on the next seed.
     *
     * A locale that counsel has already written is left exactly as it is: the
     * upgrade only fires while the body is still the single marker block.
     *
     * @param  array{id: array{excerpt: string, sections: list<string>}, en: array{excerpt: string, sections: list<string>}}  $locales
     */
    private function upgradeLegacyPlaceholder(Page $page, array $locales): void
    {
        $blocks = $page->getTranslations('content_blocks');
        $excerpt = $page->getTranslations('excerpt');
        $changed = false;

        foreach (['id', 'en'] as $locale) {
            $existing = $blocks[$locale] ?? [];

            $untouched = count($existing) === 1
                && ($existing[0]['type'] ?? '') === 'text'
                && ($existing[0]['data']['text'] ?? '') === self::PLACEHOLDER;

            if (! $untouched) {
                continue;
            }

            $blocks[$locale] = $this->blocks($locales[$locale]['sections']);
            $excerpt[$locale] = $locales[$locale]['excerpt'];
            $changed = true;
        }

        if (! $changed) {
            return;
        }

        $page->setTranslations('content_blocks', $blocks);
        $page->setTranslations('excerpt', $excerpt);
        $page->save();
    }

    /**
     * One heading + one placeholder paragraph per section, in order.
     *
     * @param  list<string>  $sections
     * @return list<array{id: string, type: string, data: array<string, string>}>
     */
    private function blocks(array $sections): array
    {
        $blocks = [];

        foreach ($sections as $heading) {
            $blocks[] = [
                'id' => (string) Str::ulid(),
                'type' => 'heading',
                'data' => ['text' => $heading, 'level' => '2'],
            ];

            $blocks[] = [
                'id' => (string) Str::ulid(),
                'type' => 'text',
                'data' => ['text' => self::PLACEHOLDER],
            ];
        }

        return $blocks;
    }
}
