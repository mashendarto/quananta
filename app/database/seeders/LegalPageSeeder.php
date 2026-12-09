<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Placeholder privacy and terms pages.
 *
 * The approved footer links to both. Until legal counsel supplies the final
 * text, the pages stay intentionally empty except for one marker so nobody
 * mistakes them for finished policy. Replace the block text, not this seeder.
 *
 * Run with the rest of the demo content:
 *   php artisan db:seed --class=PageContentSeeder
 */
class LegalPageSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');

        if ($authorId === null) {
            $this->command?->warn('LegalPageSeeder: no user found, skipping.');

            return;
        }

        $placeholder = '[ISI OLEH PENASIHAT HUKUM]';

        $pages = [
            'privacy' => [
                'id' => ['title' => 'Kebijakan Privasi', 'meta' => 'Kebijakan Privasi Quananta.'],
                'en' => ['title' => 'Privacy Policy', 'meta' => 'Quananta privacy policy.'],
                'sort' => 2,
            ],
            'terms' => [
                'id' => ['title' => 'Syarat & Ketentuan', 'meta' => 'Syarat dan ketentuan penggunaan situs Quananta.'],
                'en' => ['title' => 'Terms & Conditions', 'meta' => 'Terms and conditions for using the Quananta website.'],
                'sort' => 3,
            ],
        ];

        foreach ($pages as $slug => $locales) {
            // firstOrCreate, not updateOrCreate: rerunning the seeder after legal
            // counsel fills the placeholder must never wipe the final text.
            Page::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => [
                        'id' => $locales['id']['title'],
                        'en' => $locales['en']['title'],
                    ],
                    'content_blocks' => [
                        'id' => [['type' => 'text', 'data' => ['text' => $placeholder]]],
                        'en' => [['type' => 'text', 'data' => ['text' => $placeholder]]],
                    ],
                    'meta_title' => [
                        'id' => $locales['id']['title'],
                        'en' => $locales['en']['title'],
                    ],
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
        }
    }
}
