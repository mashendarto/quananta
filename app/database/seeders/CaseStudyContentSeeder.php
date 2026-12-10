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

        // Blank lines separate paragraphs in the story field; the model splits
        // them back into paragraphs when it renders the page.
        $paragraphs = fn (array $blocks): string => implode("\n\n", $blocks);

        $caseStudies = [
            [
                'slug' => 'case-study-1',
                'title' => ['id' => 'Restrukturisasi Utang Korporasi', 'en' => 'Corporate Debt Restructuring'],
                'description' => [
                    'id' => 'Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang tenor dan menurunkan biaya modal.',
                    'en' => 'Restructuring a national manufacturer’s debt profile to extend tenor and lower cost of capital.',
                ],
                'summary' => [
                    'id' => 'Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang tenor dan menurunkan biaya modal.',
                    'en' => 'Restructuring a national manufacturer’s debt profile to extend tenor and lower cost of capital.',
                ],
                'body' => [
                    'id' => $paragraphs([
                        'Perusahaan menghadapi jatuh tempo utang jangka pendek yang menumpuk, sementara arus kas operasional masih positif. Tujuannya bukan menghindari kewajiban, melainkan menyelaraskan jadwal pembayaran dengan siklus produksi.',
                        'Kami memetakan seluruh fasilitas yang berjalan, menguji asumsi arus kas terhadap skenario harga dan suku bunga, lalu menyusun urutan negosiasi dengan para kreditur.',
                        'Setiap kreditur melihat risiko dari sisinya sendiri. Karena itu usulan disusun per kelompok: tenor dan jaminan untuk bank, struktur pembayaran untuk pemegang obligasi, serta ruang modal kerja untuk operasional.',
                        'Hasilnya adalah perpanjangan tenor tanpa menambah agunan baru, dengan biaya modal yang lebih rendah dan ruang gerak yang cukup untuk modal kerja.',
                    ]),
                    'en' => $paragraphs([
                        'The company faced a wall of short-term maturities while operating cash flow was still positive. The goal was not to avoid obligations but to align the payment schedule with the production cycle.',
                        'We mapped every outstanding facility, stress-tested the cash flow assumptions against price and interest-rate scenarios, and sequenced the negotiations with each lender.',
                        'Each creditor views risk from its own side, so the proposal was organised group by group: tenor and collateral for the banks, a payment structure for bondholders, and working-capital headroom for operations.',
                        'The result was a tenor extension without new collateral, a lower cost of capital, and enough room to fund day-to-day operations.',
                    ]),
                ],
                'results' => [
                    'id' => [
                        'Penghematan biaya modal' => '22%',
                        'Rasio utang terhadap ekuitas' => '2,4×',
                        'Waktu financial close' => '5 bulan',
                    ],
                    'en' => [
                        'Cost of capital savings' => '22%',
                        'Debt-to-equity ratio' => '2.4×',
                        'Time to financial close' => '5 months',
                    ],
                ],
                'client_name' => 'PT Nusantara Manufaktur',
                'project_duration' => '18 bulan',
                'project_value' => 'Rp 250 miliar',
                'meta_title' => [
                    'id' => 'Restrukturisasi Utang Korporasi | Quananta',
                    'en' => 'Corporate Debt Restructuring | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang tenor dan menurunkan biaya modal.',
                    'en' => 'Restructuring a national manufacturer’s debt profile to extend tenor and lower cost of capital.',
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
                'summary' => [
                    'id' => 'Menyusun paket pembiayaan campuran untuk ekspansi kapasitas produksi dan modernisasi lini pabrik.',
                    'en' => 'Structuring a blended financing package for production capacity expansion and plant modernization.',
                ],
                'body' => [
                    'id' => $paragraphs([
                        'Pabrik beroperasi mendekati kapasitas penuh sementara permintaan dari pasar ekspor terus naik. Ekspansi dibutuhkan, tetapi anggaran internal hanya menutup sebagian dari belanja modal.',
                        'Kami memisahkan kebutuhan menjadi tiga lapis: lahan dan bangunan, mesin produksi, serta modal kerja awal. Setiap lapis punya profil risiko dan sumber dana yang berbeda.',
                        'Pembiayaan disusun campuran antara kredit investasi bank, fasilitas modal kerja, dan pendanaan vendor untuk lini mesin. Jaminan dan covenant disesuaikan dengan arus kas proyek, bukan neraca korporasi.',
                        'Pabrik mulai beroperasi sesuai jadwal tanpa mengganggu produksi yang sedang berjalan, dengan ruang kapasitas yang cukup untuk tiga tahun pertumbuhan.',
                    ]),
                    'en' => $paragraphs([
                        'The plant was running near full capacity while export demand kept climbing. Expansion was necessary, but the internal budget covered only part of the capital expenditure.',
                        'We split the requirement into three layers: land and buildings, production machinery, and initial working capital. Each layer carried a different risk profile and funding source.',
                        'The package blended bank investment credit, a working-capital facility, and vendor financing for the machine line. Collateral and covenants were tied to project cash flow rather than the corporate balance sheet.',
                        'The plant opened on schedule without disrupting existing production, with enough capacity headroom for three years of growth.',
                    ]),
                ],
                'results' => [
                    'id' => [
                        'Kapasitas produksi' => '+35%',
                        'Pendanaan campuran' => '3 bank',
                        'Waktu financial close' => '7 bulan',
                    ],
                    'en' => [
                        'Production capacity' => '+35%',
                        'Blended lenders' => '3 banks',
                        'Time to financial close' => '7 months',
                    ],
                ],
                'client_name' => 'PT Arunika Pangan Sejahtera',
                'project_duration' => '24 bulan',
                'project_value' => 'Rp 420 miliar',
                'meta_title' => [
                    'id' => 'Pendanaan Ekspansi Pabrik | Quananta',
                    'en' => 'Factory Expansion Financing | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Menyusun paket pembiayaan campuran untuk ekspansi kapasitas produksi dan modernisasi lini pabrik.',
                    'en' => 'Structuring a blended financing package for production capacity expansion and plant modernization.',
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
                'summary' => [
                    'id' => 'Mengevaluasi portofolio kredit dan merancang ulang kebijakan risiko untuk menekan rasio kredit bermasalah.',
                    'en' => 'Evaluating the credit portfolio and redesigning risk policy to reduce the non-performing loan ratio.',
                ],
                'body' => [
                    'id' => $paragraphs([
                        'Portofolio kredit tumbuh cepat tetapi kualitasnya mulai terkikis. Manajemen membutuhkan gambaran yang jujur tentang konsentrasi risiko sebelum kebijakan baru diambil.',
                        'Kami memecah portofolio per sektor, tenor, dan jenis jaminan, lalu menguji ulang peringkat internal terhadap data tunggakan terkini.',
                        'Kebijakan baru menetapkan batas konsentrasi, ambang persetujuan berjenjang, dan proses pemantauan awal untuk nasabah yang menunjukkan tanda stres.',
                        'Rasio kredit bermasalah turun dalam dua kuartal tanpa menekan pertumbuhan kredit yang sehat.',
                    ]),
                    'en' => $paragraphs([
                        'The credit portfolio had grown quickly, but its quality was starting to erode. Management needed an honest view of risk concentration before setting new policy.',
                        'We broke the portfolio down by sector, tenor, and collateral type, then re-tested the internal ratings against the latest delinquency data.',
                        'The new policy set concentration limits, tiered approval thresholds, and an early-warning process for borrowers showing signs of stress.',
                        'The non-performing loan ratio fell within two quarters without suppressing healthy credit growth.',
                    ]),
                ],
                'results' => [
                    'id' => [
                        'Rasio NPL' => '3,8% → 1,9%',
                        'Biaya risiko kredit' => '−18%',
                        'Waktu tinjauan portofolio' => '6 minggu',
                    ],
                    'en' => [
                        'NPL ratio' => '3.8% → 1.9%',
                        'Credit risk cost' => '−18%',
                        'Portfolio review time' => '6 weeks',
                    ],
                ],
                'client_name' => 'PT Cakrawala Niaga',
                'project_duration' => '12 bulan',
                'project_value' => 'Rp 1,2 triliun',
                'meta_title' => [
                    'id' => 'Optimasi Portofolio Kredit | Quananta',
                    'en' => 'Credit Portfolio Optimization | Quananta',
                ],
                'meta_description' => [
                    'id' => 'Mengevaluasi portofolio kredit dan merancang ulang kebijakan risiko untuk menekan rasio kredit bermasalah.',
                    'en' => 'Evaluating the credit portfolio and redesigning risk policy to reduce the non-performing loan ratio.',
                ],
                'service' => 'credit-portfolio-advisory',
            ],
        ];

        /** @var array<string, string> $featuredImages */
        $featuredImages = [
            'case-study-1' => 'images/home/case-1-hero.webp',
            'case-study-2' => 'images/home/case-2-card.webp',
            'case-study-3' => 'images/home/case-3-card.webp',
        ];

        // Two 3:2 frames for the first case study so the gallery section has
        // something to show in the demo. Real records upload their own photos.
        /** @var array<string, list<array{0: string, 1: string}>> $galleryImages */
        $galleryImages = [
            'case-study-1' => [
                ['images/home/case-2-card.webp', 'Gudang distribusi dan fasilitas logistik industri'],
                ['images/home/case-3-card.webp', 'Fasad gedung perkantoran keuangan di Jakarta'],
            ],
        ];

        $serviceIds = Service::query()->pluck('id')->all();

        foreach ($caseStudies as $attributes) {
            $serviceSlug = $attributes['service'];
            unset($attributes['service']);

            $caseStudy = CaseStudy::query()->updateOrCreate(
                ['slug' => $attributes['slug']],
                [
                    ...$attributes,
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

            foreach ($galleryImages[$attributes['slug']] ?? [] as [$path, $alt]) {
                if (! file_exists(public_path($path))) {
                    continue;
                }

                $caseStudy->addMedia(public_path($path))
                    ->preservingOriginal()
                    ->withCustomProperties(['alt' => $alt])
                    ->toMediaCollection('gallery');
            }
        }
    }
}
