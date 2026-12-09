<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo bilingual case-study content.
 *
 * Not registered in DatabaseSeeder — run explicitly when demo data is needed:
 *   php artisan db:seed --class=CaseStudyContentSeeder
 */
class CaseStudyContentSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');

        if ($authorId === null) {
            $this->command?->warn('CaseStudyContentSeeder: no user found, skipping.');

            return;
        }

        $caseStudies = [
            [
                'slug' => 'case-study-1',
                'title' => ['id' => 'Restrukturisasi Utang Korporasi', 'en' => 'Corporate Debt Restructuring'],
                'description' => [
                    'id' => 'Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang tenor dan menurunkan biaya modal.',
                    'en' => 'Restructuring a national manufacturer’s debt profile to extend tenor and lower cost of capital.',
                ],
                'meta_title' => [
                    'id' => 'Restrukturisasi Utang Korporasi | Quananta',
                    'en' => 'Corporate Debt Restructuring | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang tenor dan menurunkan biaya modal.',
                    'en' => 'Restructuring a national manufacturer’s debt profile to extend tenor and lower cost of capital.',
                ],
                'results' => [
                    'id' => ['nilai_proyek' => 'Rp 250 miliar', 'durasi' => '18 bulan', 'penghematan' => '22%'],
                    'en' => ['project_value' => 'IDR 250 billion', 'duration' => '18 months', 'savings' => '22%'],
                ],
                'service' => 'structured-project-financing',
            ],
            [
                'slug' => 'case-study-2',
                'title' => ['id' => 'Pendanaan Ekspansi Pabrik', 'en' => 'Factory Expansion Financing'],
                'description' => [
                    'id' => 'Menyusun paket pembiayaan campuran untuk ekspansi kapasitas produksi dan modernisasi lini pabrik.',
                    'en' => 'Structuring a blended financing package for production capacity expansion and plant modernization.',
                ],
                'meta_title' => [
                    'id' => 'Pendanaan Ekspansi Pabrik | Quananta',
                    'en' => 'Factory Expansion Financing | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Menyusun paket pembiayaan campuran untuk ekspansi kapasitas produksi dan modernisasi lini pabrik.',
                    'en' => 'Structuring a blended financing package for production capacity expansion and plant modernization.',
                ],
                'results' => [
                    'id' => ['nilai_proyek' => 'Rp 420 miliar', 'durasi' => '24 bulan', 'kapasitas' => '+35%'],
                    'en' => ['project_value' => 'IDR 420 billion', 'duration' => '24 months', 'capacity' => '+35%'],
                ],
                'service' => 'bank-relationship-management',
            ],
            [
                'slug' => 'case-study-3',
                'title' => ['id' => 'Optimasi Portofolio Kredit', 'en' => 'Credit Portfolio Optimization'],
                'description' => [
                    'id' => 'Mengevaluasi portofolio kredit dan merancang ulang kebijakan risiko untuk menekan rasio kredit bermasalah.',
                    'en' => 'Evaluating the credit portfolio and redesigning risk policy to reduce the non-performing loan ratio.',
                ],
                'meta_title' => [
                    'id' => 'Optimasi Portofolio Kredit | Quananta',
                    'en' => 'Credit Portfolio Optimization | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Mengevaluasi portofolio kredit dan merancang ulang kebijakan risiko untuk menekan rasio kredit bermasalah.',
                    'en' => 'Evaluating the credit portfolio and redesigning risk policy to reduce the non-performing loan ratio.',
                ],
                'results' => [
                    'id' => ['nilai_proyek' => 'Rp 1,2 triliun', 'durasi' => '12 bulan', 'npl' => '3,8% → 1,9%'],
                    'en' => ['project_value' => 'IDR 1.2 trillion', 'duration' => '12 months', 'npl' => '3.8% → 1.9%'],
                ],
                'service' => 'credit-portfolio-advisory',
            ],
        ];

        $featuredImages = [
            'case-study-1' => 'images/home/case-1-hero.webp',
            'case-study-2' => 'images/home/case-2-card.webp',
            'case-study-3' => 'images/home/case-3-card.webp',
        ];

        $serviceIds = Service::query()->pluck('id')->all();

        foreach ($caseStudies as $attributes) {
            $serviceSlug = $attributes['service'];
            unset($attributes['service']);

            $caseStudy = CaseStudy::query()->updateOrCreate(
                ['slug' => $attributes['slug']],
                [
                    ...$attributes,
                    'client_name' => 'PT Nusantara Manufaktur',
                    'status' => Status::ACTIVE,
                    'published_at' => now(),
                    'author_id' => $authorId,
                ]
            );

            $serviceId = Service::query()->where('slug', $serviceSlug)->value('id');

            if ($serviceId !== null) {
                $caseStudy->services()->syncWithoutDetaching([$serviceId]);
            }

            // Demo state: every case study is related to every service so each
            // service detail page shows a full row of three cards. Replace these
            // relations from the admin before publishing for real.
            $caseStudy->services()->syncWithoutDetaching($serviceIds);

            $image = $featuredImages[$attributes['slug']] ?? null;

            if ($image !== null && ! $caseStudy->hasMedia('featured_image')) {
                $path = public_path($image);

                if (file_exists($path)) {
                    $caseStudy->addMedia($path)
                        ->preservingOriginal()
                        ->toMediaCollection('featured_image');
                }
            }
        }
    }
}
