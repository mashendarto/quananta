<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo bilingual service content.
 *
 * Not registered in DatabaseSeeder — run explicitly when demo data is needed:
 *   php artisan db:seed --class=ServiceContentSeeder
 */
class ServiceContentSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');

        if ($authorId === null) {
            $this->command?->warn('ServiceContentSeeder: no user found, skipping.');

            return;
        }

        $services = [
            [
                'slug' => 'structured-project-financing',
                'title' => ['id' => 'Pembiayaan Proyek Terstruktur', 'en' => 'Structured Project Financing'],
                'short_description' => [
                    'id' => 'Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks.',
                    'en' => 'Blended debt, equity, and mezzanine capital for complex capital projects.',
                ],
            ],
            [
                'slug' => 'bank-relationship-management',
                'title' => ['id' => 'Manajemen Relasi Bank', 'en' => 'Bank Relationship Management'],
                'short_description' => [
                    'id' => 'Akses ke jaringan bank mitra dan lembaga pembiayaan pembangunan yang terkurasi.',
                    'en' => 'Access to a curated network of partner banks and development finance institutions.',
                ],
            ],
            [
                'slug' => 'credit-portfolio-advisory',
                'title' => ['id' => 'Advisory Portofolio Kredit', 'en' => 'Credit Portfolio Advisory'],
                'short_description' => [
                    'id' => 'Evaluasi portofolio, restrukturisasi, dan optimalisasi kapasitas kredit.',
                    'en' => 'Portfolio evaluation, restructuring, and credit capacity optimization.',
                ],
            ],
        ];

        foreach ($services as $attributes) {
            Service::query()->updateOrCreate(
                ['slug' => $attributes['slug']],
                [
                    ...$attributes,
                    'status' => Status::ACTIVE,
                    'published_at' => now(),
                    'author_id' => $authorId,
                ]
            );
        }
    }
}
