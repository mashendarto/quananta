<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Bilingual CMS shell for the About page.
 *
 * The title and meta live on the page; every other string on /about is edited
 * from the Tentang screen (App\Support\AboutSettings) and falls back to
 * lang/site.php. firstOrCreate keeps re-runs from overwriting admin edits.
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

        $this->call(LegalPageSeeder::class);
    }
}
