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
                'meta_title' => [
                    'id' => 'Pembiayaan Proyek Terstruktur | Quananta',
                    'en' => 'Structured Project Financing | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks bersama Quananta.',
                    'en' => 'Blended debt, equity, and mezzanine capital for complex capital projects with Quananta.',
                ],
            ],
            [
                'slug' => 'bank-relationship-management',
                'title' => ['id' => 'Manajemen Relasi Bank', 'en' => 'Bank Relationship Management'],
                'short_description' => [
                    'id' => 'Akses ke jaringan bank mitra dan lembaga pembiayaan pembangunan yang terkurasi.',
                    'en' => 'Access to a curated network of partner banks and development finance institutions.',
                ],
                'meta_title' => [
                    'id' => 'Manajemen Relasi Bank | Quananta',
                    'en' => 'Bank Relationship Management | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Akses ke jaringan bank mitra dan lembaga pembiayaan pembangunan yang terkurasi untuk kebutuhan bisnis Anda.',
                    'en' => 'Access to a curated network of partner banks and development finance institutions for your business needs.',
                ],
            ],
            [
                'slug' => 'credit-portfolio-advisory',
                'title' => ['id' => 'Advisory Portofolio Kredit', 'en' => 'Credit Portfolio Advisory'],
                'short_description' => [
                    'id' => 'Evaluasi portofolio, restrukturisasi, dan optimalisasi kapasitas kredit.',
                    'en' => 'Portfolio evaluation, restructuring, and credit capacity optimization.',
                ],
                'meta_title' => [
                    'id' => 'Advisory Portofolio Kredit | Quananta',
                    'en' => 'Credit Portfolio Advisory | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Evaluasi portofolio, restrukturisasi, dan optimalisasi kapasitas kredit untuk lembaga keuangan dan korporasi.',
                    'en' => 'Portfolio evaluation, restructuring, and credit capacity optimization for financial institutions and corporates.',
                ],
            ],
            [
                'slug' => 'bank-instruments-guarantees',
                'title' => ['id' => 'Instrumen Bank & Penjaminan', 'en' => 'Bank Instruments & Guarantees'],
                'short_description' => [
                    'id' => 'Fasilitasi LC, SBLC, dan bank garansi untuk mendukung transaksi bisnis.',
                    'en' => 'Facilitating LC, SBLC, and bank guarantees to support business transactions.',
                ],
                'meta_title' => [
                    'id' => 'Instrumen Bank & Penjaminan | Quananta',
                    'en' => 'Bank Instruments & Guarantees | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Fasilitasi LC, SBLC, dan bank garansi untuk mendukung transaksi bisnis lintas negara.',
                    'en' => 'Facilitating LC, SBLC, and bank guarantees to support cross-border business transactions.',
                ],
            ],
            [
                'slug' => 'international-trade-transactions',
                'title' => ['id' => 'Transaksi Perdagangan Internasional', 'en' => 'International Trade Transactions'],
                'short_description' => [
                    'id' => 'Struktur pembiayaan ekspor-impor dan mitigasi risiko perdagangan global.',
                    'en' => 'Export-import financing structures and global trade risk mitigation.',
                ],
                'meta_title' => [
                    'id' => 'Transaksi Perdagangan Internasional | Quananta',
                    'en' => 'International Trade Transactions | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Struktur pembiayaan ekspor-impor dan mitigasi risiko perdagangan global untuk ekspansi bisnis Anda.',
                    'en' => 'Export-import financing structures and global trade risk mitigation for your business expansion.',
                ],
            ],
            [
                'slug' => 'risk-advisory',
                'title' => ['id' => 'Risk Advisory', 'en' => 'Risk Advisory'],
                'short_description' => [
                    'id' => 'Identifikasi, penilaian, dan mitigasi risiko keuangan pada struktur pembiayaan dan operasional bisnis.',
                    'en' => 'Identification, assessment, and mitigation of financial risk across financing structures and business operations.',
                ],
                'meta_title' => [
                    'id' => 'Risk Advisory | Quananta',
                    'en' => 'Risk Advisory | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Identifikasi, penilaian, dan mitigasi risiko keuangan pada struktur pembiayaan dan operasional bisnis.',
                    'en' => 'Identification, assessment, and mitigation of financial risk across financing structures and business operations.',
                ],
            ],
        ];

        foreach ($services as $index => $attributes) {
            Service::query()->updateOrCreate(
                ['slug' => $attributes['slug']],
                [
                    ...$attributes,
                    'status' => Status::ACTIVE,
                    'sort_order' => $index + 1,
                    'published_at' => now(),
                    'author_id' => $authorId,
                ]
            );
        }
    }
}
