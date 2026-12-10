<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo bilingual blog content.
 *
 * Not registered in DatabaseSeeder — run explicitly when demo data is needed:
 *   php artisan db:seed --class=BlogPostContentSeeder
 */
class BlogPostContentSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');

        if ($authorId === null) {
            $this->command?->warn('BlogPostContentSeeder: no user found, skipping.');

            return;
        }

        BlogPost::query()->whereIn('slug', ['blog-post-1', 'blog-post-2', 'blog-post-3', 'blog-post-4'])->delete();

        $block = fn (string $text) => [['type' => 'text', 'data' => ['text' => $text]]];

        $posts = [
            [
                'slug' => 'membaca-siklus-suku-bunga-pembiayaan',
                'title' => ['id' => 'Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan', 'en' => 'Reading Interest Rate Cycles for Financing Decisions'],
                'excerpt' => [
                    'id' => 'Bagaimana pergerakan suku bunga memengaruhi tenor, biaya, dan struktur pembiayaan proyek.',
                    'en' => 'How interest rate movements shape tenor, cost, and project financing structure.',
                ],
                'meta_title' => [
                    'id' => 'Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan',
                    'en' => 'Reading Interest Rate Cycles for Financing Decisions',
                ],
                'meta_description' => [
                    'id' => 'Bagaimana pergerakan suku bunga memengaruhi tenor, biaya, dan struktur pembiayaan proyek.',
                    'en' => 'How interest rate movements shape tenor, cost, and project financing structure.',
                ],
                'content' => [
                    'id' => $block('Suku bunga bukan sekadar angka di berita. Bagi manajer keuangan, arah siklus menentukan kapan tenor panjang layak dikunci dan kapan struktur mengambang lebih efisien.'),
                    'en' => $block('Interest rates are not just headlines. For finance managers, the direction of the cycle determines when to lock long tenors and when floating structures are more efficient.'),
                ],
                'category' => ['id' => 'Pembiayaan Korporasi', 'en' => 'Corporate Financing'],
                'tags' => ['pembiayaan', 'suku-bunga', 'manajemen-risiko'],
            ],
            [
                'slug' => 'lima-pertanyaan-sebelum-kredit-investasi',
                'title' => ['id' => 'Lima Pertanyaan Sebelum Mengajukan Kredit Investasi', 'en' => 'Five Questions Before Applying for Investment Credit'],
                'excerpt' => [
                    'id' => 'Daftar periksa praktis agar pengajuan kredit investasi lolos analisis bank tanpa revisi berulang.',
                    'en' => 'A practical checklist so investment credit applications clear bank analysis without repeated revisions.',
                ],
                'meta_title' => [
                    'id' => 'Lima Pertanyaan Sebelum Mengajukan Kredit Investasi',
                    'en' => 'Five Questions Before Applying for Investment Credit',
                ],
                'meta_description' => [
                    'id' => 'Daftar periksa praktis agar pengajuan kredit investasi lolos analisis bank tanpa revisi berulang.',
                    'en' => 'A practical checklist so investment credit applications clear bank analysis without repeated revisions.',
                ],
                'content' => [
                    'id' => $block('Bank menilai lebih dari proyeksi laba. Kualitas laporan keuangan, kejelasan penggunaan dana, dan kesiapan agunan sama pentingnya dengan cerita pertumbuhan.'),
                    'en' => $block('Banks assess more than profit projections. Financial statement quality, clarity of fund usage, and collateral readiness matter as much as the growth story.'),
                ],
                'category' => ['id' => 'Perbankan & Kredit', 'en' => 'Banking & Credit'],
                'tags' => ['pembiayaan', 'perbankan'],
            ],
            [
                'slug' => 'restrukturisasi-utang-kapan-memulai',
                'title' => ['id' => 'Restrukturisasi Utang: Kapan dan Bagaimana Memulainya', 'en' => 'Debt Restructuring: When and How to Start'],
                'excerpt' => [
                    'id' => 'Sinyal awal tekanan arus kas dan langkah restrukturisasi yang menjaga kepercayaan kreditur.',
                    'en' => 'Early signals of cash flow pressure and restructuring steps that preserve creditor confidence.',
                ],
                'meta_title' => [
                    'id' => 'Restrukturisasi Utang: Kapan dan Bagaimana Memulainya',
                    'en' => 'Debt Restructuring: When and How to Start',
                ],
                'meta_description' => [
                    'id' => 'Sinyal awal tekanan arus kas dan langkah restrukturisasi yang menjaga kepercayaan kreditur.',
                    'en' => 'Early signals of cash flow pressure and restructuring steps that preserve creditor confidence.',
                ],
                'content' => [
                    'id' => $block('Restrukturisasi yang berhasil dimulai jauh sebelum kovenan dilanggar. Transparansi arus kas dan komunikasi dini dengan kreditur menentukan ruang negosiasi.'),
                    'en' => $block('Successful restructuring starts long before a covenant breach. Cash flow transparency and early creditor communication determine negotiating room.'),
                ],
                'category' => ['id' => 'Restrukturisasi', 'en' => 'Restructuring'],
                'tags' => ['restrukturisasi', 'manajemen-risiko'],
            ],
            [
                'slug' => 'menyusun-portofolio-kredit-tahan-siklus',
                'title' => ['id' => 'Menyusun Portofolio Kredit yang Tahan Siklus', 'en' => 'Building a Credit Portfolio That Withstands Cycles'],
                'excerpt' => [
                    'id' => 'Diversifikasi sektor, batas konsentrasi, dan uji stres sederhana untuk portofolio kredit yang lebih tahan guncangan.',
                    'en' => 'Sector diversification, concentration limits, and simple stress tests for a more resilient credit portfolio.',
                ],
                'meta_title' => [
                    'id' => 'Menyusun Portofolio Kredit yang Tahan Siklus',
                    'en' => 'Building a Credit Portfolio That Withstands Cycles',
                ],
                'meta_description' => [
                    'id' => 'Diversifikasi sektor, batas konsentrasi, dan uji stres sederhana untuk portofolio kredit yang lebih tahan guncangan.',
                    'en' => 'Sector diversification, concentration limits, and simple stress tests for a more resilient credit portfolio.',
                ],
                'content' => [
                    'id' => $block('Portofolio yang sehat bukan yang bebas risiko, melainkan yang risikonya dipahami dan dibatasi. Batas konsentrasi per sektor adalah pertahanan pertama.'),
                    'en' => $block('A healthy portfolio is not risk-free; it is one whose risks are understood and bounded. Sector concentration limits are the first line of defense.'),
                ],
                'category' => ['id' => 'Manajemen Risiko', 'en' => 'Risk Management'],
                'tags' => ['portofolio', 'manajemen-risiko'],
            ],
        ];

        foreach ($posts as $index => $attributes) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $attributes['slug']],
                [
                    ...$attributes,
                    'status' => Status::ACTIVE,
                    'published_at' => now()->subDays($index),
                    'author_id' => $authorId,
                ]
            );
        }
    }
}
