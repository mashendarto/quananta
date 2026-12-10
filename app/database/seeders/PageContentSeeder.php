<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Bilingual CMS shell for the About and Contact pages.
 *
 * On both pages the title and meta live on the page row. Every other string on
 * /about is edited from the Tentang screen (App\Support\AboutSettings) and on
 * /contact from the Kontak screen (App\Support\ContactSettings), each falling
 * back to lang/site.php. The form labels stay UI copy, not content.
 * firstOrCreate keeps re-runs from overwriting admin edits.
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

        Page::query()->firstOrCreate(
            ['slug' => 'about'],
            [
                'title' => ['id' => 'Tentang Quananta', 'en' => 'About Quananta'],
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

        Page::query()->firstOrCreate(
            ['slug' => 'contact'],
            [
                'title' => ['id' => 'Kontak Kami', 'en' => 'Contact Us'],
                'meta_title' => ['id' => 'Kontak Kami', 'en' => 'Contact Us'],
                'meta_description' => [
                    'id' => 'Hubungi Quananta untuk konsultasi gratis atau pertanyaan lebih lanjut.',
                    'en' => 'Reach out to Quananta for a free consultation or further questions.',
                ],
                'status' => Status::ACTIVE,
                'sort_order' => 2,
                'published_at' => now(),
                'author_id' => $authorId,
            ]
        );

        $this->call(LegalPageSeeder::class);
    }
}
