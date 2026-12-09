<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Bilingual CMS content for the About page.
 *
 * The About view falls back to the site translation files when no page exists,
 * so this seeder makes the story section editable from the admin panel without
 * changing the rendered copy.
 *
 * Not registered in DatabaseSeeder — run explicitly when demo data is needed:
 *   php artisan db:seed --class=PageContentSeeder
 */
class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');

        if ($authorId === null) {
            $this->command?->warn('PageContentSeeder: no user found, skipping.');

            return;
        }

        $block = fn (string $text) => ['type' => 'text', 'data' => ['text' => $text]];

        Page::query()->updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => ['id' => 'Tentang Quananta', 'en' => 'About Quananta'],
                'content_blocks' => [
                    'id' => [
                        $block('Quananta adalah firma financial consulting yang berkomitmen membantu bisnis Indonesia mencapai tujuan keuangannya.'),
                        $block('Tim kami terdiri dari profesional dengan pengalaman puluhan tahun di bidang keuangan, investasi, dan manajemen risiko.'),
                    ],
                    'en' => [
                        $block('We are a financial consulting firm committed to helping Indonesian businesses reach their financial goals.'),
                        $block('Our team consists of professionals with decades of experience in finance, investment, and risk management.'),
                    ],
                ],
                'meta_title' => ['id' => 'Tentang Quananta', 'en' => 'About Quananta'],
                'meta_description' => [
                    'id' => 'Quananta adalah firma financial consulting yang berkomitmen membantu bisnis Indonesia mencapai tujuan keuangannya.',
                    'en' => 'We are a financial consulting firm committed to helping Indonesian businesses reach their financial goals.',
                ],
                'status' => Status::ACTIVE,
                'sort_order' => 1,
                'published_at' => now(),
                'author_id' => $authorId,
            ]
        );

        $this->call(LegalPageSeeder::class);
    }
}
