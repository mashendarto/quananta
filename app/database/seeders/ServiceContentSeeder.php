<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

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

        foreach ($this->services() as $index => $attributes) {
            $blocks = $attributes['blocks'];
            unset($attributes['blocks']);

            $slug = $attributes['slug'];

            Service::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    ...$attributes,
                    'full_content' => [
                        'id' => $this->blocks($slug, $blocks['id']),
                        'en' => $this->blocks($slug, $blocks['en']),
                    ],
                    'status' => Status::ACTIVE,
                    'sort_order' => $index + 1,
                    'published_at' => now(),
                    'author_id' => $authorId,
                ]
            );
        }
    }

    /**
     * Turn a content outline into normalized blocks: two opening paragraphs,
     * a section heading, a bulleted list, then the closing paragraphs.
     *
     * @param  array{paragraphs: array<int, string>, heading: string, items: array<int, string>}  $outline
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    private function blocks(string $slug, array $outline): array
    {
        $paragraphs = $outline['paragraphs'];
        $blocks = [];

        foreach (array_splice($paragraphs, 0, 2) as $paragraph) {
            $blocks[] = $this->block('text', ['text' => $paragraph]);
        }

        $blocks[] = $this->block('heading', ['text' => $outline['heading'], 'level' => '2']);
        $blocks[] = $this->block('list', [
            'items' => implode("\n", $outline['items']),
            'style' => 'unordered',
        ]);

        foreach ($paragraphs as $paragraph) {
            $blocks[] = $this->block('text', ['text' => $paragraph]);
        }

        return array_map(function (array $block, int $position) use ($slug) {
            $block['id'] = $slug.'-'.str_pad((string) ($position + 1), 2, '0', STR_PAD_LEFT);

            return $block;
        }, $blocks, array_keys($blocks));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{id: string, type: string, data: array<string, mixed>}
     */
    private function block(string $type, array $data): array
    {
        return ['id' => (string) Str::ulid(), 'type' => $type, 'data' => $data];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function services(): array
    {
        return [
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
                'blocks' => [
                    'id' => [
                        'paragraphs' => [
                            'Proyek berskala besar jarang dapat dibiayai oleh satu sumber dana. Kebutuhan modalnya berlapis: ekuitas sponsor di lapisan pertama, utang senior dengan jaminan aset, dan mezzanine untuk menutup selisih di antara keduanya.',
                            'Kami memulai dari pemetaan kebutuhan modal, arus kas proyek, dan profil risiko para pihak. Dari situ disusun komposisi pembiayaan yang sesuai dengan tenor, jadwal konstruksi, dan kapasitas penjaminan masing-masing pihak.',
                            'Setiap asumsi diuji terhadap skenario yang buruk: kenaikan biaya konstruksi, keterlambatan penyelesaian, dan pergeseran suku bunga. Struktur yang baik tetap berdiri ketika satu asumsi meleset.',
                            'Kami menyiapkan informasi proyek yang dibutuhkan kreditur, menyusun model keuangan, dan mendampingi due diligence agar negosiasi berjalan pada satu versi angka.',
                            'Sepanjang proses, keputusan tetap berada di tangan pemilik proyek. Peran kami adalah memastikan setiap opsi pembiayaan dijelaskan lengkap dengan konsekuensinya.',
                        ],
                        'heading' => 'Cakupan',
                        'items' => [
                            'Pemetaan dan uji kelayakan struktur pembiayaan',
                            'Penyusunan komposisi utang, ekuitas, dan mezzanine',
                            'Penataan jaminan dan perjanjian dengan kreditur',
                            'Pendampingan hingga financial close',
                        ],
                    ],
                    'en' => [
                        'paragraphs' => [
                            'Large projects are rarely funded from a single source. Capital needs come in layers: sponsor equity first, senior debt secured by project assets, and mezzanine to bridge the gap between them.',
                            'We start by mapping capital needs, project cash flow, and the risk profile of every party involved. From there we build a financing mix that matches tenor, construction schedule, and each party’s capacity to provide security.',
                            'Every assumption is tested against adverse scenarios: construction cost overruns, delayed completion, and interest rate shifts. A sound structure keeps standing when one assumption misses.',
                            'We prepare the project information creditors require, build the financial model, and support due diligence so negotiations run on a single set of numbers.',
                            'Throughout the process, decisions stay with the project owner. Our role is to make sure every financing option is explained together with its consequences.',
                        ],
                        'heading' => 'Scope',
                        'items' => [
                            'Financing structure mapping and feasibility testing',
                            'Debt, equity, and mezzanine composition',
                            'Security package and creditor agreement design',
                            'Support through financial close',
                        ],
                    ],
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
                'blocks' => [
                    'id' => [
                        'paragraphs' => [
                            'Hubungan dengan bank bukan sekadar daftar kontak. Yang menentukan adalah pemahaman atas kriteria masing-masing kreditur dan kesiapan dokumen sebelum pengajuan.',
                            'Kami memetakan bank mitra dan lembaga pembiayaan pembangunan berdasarkan sektor, ukuran fasilitas, dan selera risiko, lalu mencocokkannya dengan kebutuhan pendanaan Anda.',
                            'Pengajuan disiapkan sebagai satu paket yang konsisten: laporan keuangan, proyeksi, dan penjelasan penggunaan dana. Perbedaan versi dokumen adalah penyebab paling umum dari pertanyaan yang berulang.',
                            'Kami mendampingi pertemuan dengan kreditur dan membantu menerjemahkan syarat komersial menjadi pilihan yang bisa dibandingkan antarpenawaran.',
                            'Setelah fasilitas berjalan, relasi tetap dirawat: pemantauan covenant, pelaporan berkala, dan persiapan ketika kebutuhan pendanaan berikutnya muncul.',
                        ],
                        'heading' => 'Cakupan',
                        'items' => [
                            'Pemetaan kreditur dan prioritas pengajuan',
                            'Penyusunan profil perusahaan dan paket informasi',
                            'Pendampingan presentasi dan negosiasi fasilitas',
                            'Pemantauan komitmen dan perpanjangan fasilitas',
                        ],
                    ],
                    'en' => [
                        'paragraphs' => [
                            'A banking relationship is more than a contact list. What matters is understanding each creditor’s criteria and having the documents ready before the application is filed.',
                            'We map partner banks and development finance institutions by sector, facility size, and risk appetite, then match them against your funding needs.',
                            'The application is prepared as one consistent package: financial statements, projections, and a clear use of funds. Mismatched document versions are the most common source of repeated questions.',
                            'We join meetings with creditors and help translate commercial terms into offers that can be compared on equal footing.',
                            'Once facilities are running, the relationship is maintained: covenant monitoring, periodic reporting, and preparation for the next funding need.',
                        ],
                        'heading' => 'Scope',
                        'items' => [
                            'Creditor mapping and application priorities',
                            'Company profile and information package',
                            'Presentation and facility negotiation support',
                            'Commitment monitoring and facility renewals',
                        ],
                    ],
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
                'blocks' => [
                    'id' => [
                        'paragraphs' => [
                            'Portofolio kredit yang sehat bukan yang paling kecil risikonya, melainkan yang risikonya dipahami dan dipagari dengan batas yang jelas.',
                            'Kami menelaah komposisi portofolio, konsentrasi sektor, dan kualitas aset, lalu menguji kebijakan yang berlaku terhadap kondisi portofolio saat ini.',
                            'Analisis dilakukan pada tingkat portofolio dan pada tingkat debitur utama, karena risiko sering muncul dari beberapa eksposur besar, bukan dari rata-rata.',
                            'Rekomendasi disusun agar dapat dijalankan: prioritas tindakan, pemilik proses, dan ukuran yang dipantau setiap bulan.',
                            'Kami tidak menjual skor. Yang kami serahkan adalah alasan di balik setiap rekomendasi, sehingga tim internal dapat mempertahankannya saat kondisi berubah.',
                        ],
                        'heading' => 'Cakupan',
                        'items' => [
                            'Diagnostik komposisi dan konsentrasi portofolio',
                            'Penilaian kualitas aset dan kebijakan penyisihan',
                            'Restrukturisasi fasilitas bermasalah',
                            'Perancangan ulang kebijakan kredit dan limit',
                        ],
                    ],
                    'en' => [
                        'paragraphs' => [
                            'A healthy credit portfolio is not the one with the least risk, but the one whose risk is understood and bounded by explicit limits.',
                            'We review portfolio composition, sector concentration, and asset quality, then test existing policy against the portfolio as it stands today.',
                            'Analysis runs at portfolio level and at the level of key borrowers, because risk usually emerges from a handful of large exposures rather than the average.',
                            'Recommendations are written to be executed: action priorities, process owners, and measures reviewed every month.',
                            'We do not sell scores. We hand over the reasoning behind every recommendation, so the internal team can defend it when conditions change.',
                        ],
                        'heading' => 'Scope',
                        'items' => [
                            'Portfolio composition and concentration diagnostics',
                            'Asset quality and provisioning policy review',
                            'Restructuring of distressed facilities',
                            'Credit policy and limit redesign',
                        ],
                    ],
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
                'blocks' => [
                    'id' => [
                        'paragraphs' => [
                            'Letter of credit, standby LC, dan bank garansi adalah alat untuk membuat transaksi berjalan ketika kepercayaan belum cukup. Nilainya terletak pada syarat yang tepat, bukan pada nilainya yang besar.',
                            'Kami menelaah kontrak dagang atau kontrak kerja, lalu menentukan instrumen yang sesuai dengan kewajiban yang harus dijamin dan risiko yang ingin dipindahkan.',
                            'Syarat instrumen yang longgar dapat menjadi beban, sedangkan syarat yang terlalu ketat membuat transaksi macet. Keseimbangan itu yang kami jaga.',
                            'Kami berkoordinasi dengan bank penerbit dan pihak lawan transaksi agar dokumen, jadwal, dan biaya dapat diprediksi sejak awal.',
                            'Untuk transaksi berulang, kami membantu menyusun pola dokumen sehingga penerbitan berikutnya tidak dimulai dari nol.',
                        ],
                        'heading' => 'Cakupan',
                        'items' => [
                            'Penelaahan kontrak dan kewajiban yang dijamin',
                            'Pemilihan instrumen dan struktur penjaminan',
                            'Penyusunan dokumen dan syarat bank',
                            'Pendampingan penerbitan dan perpanjangan',
                        ],
                    ],
                    'en' => [
                        'paragraphs' => [
                            'Letters of credit, standby LCs, and bank guarantees keep transactions moving when trust alone is not enough. Their value lies in the right terms, not in a large face amount.',
                            'We review the trade or works contract, then select the instrument that matches the obligation being secured and the risk to be transferred.',
                            'Terms that are too loose become a liability; terms that are too strict stall the transaction. We hold that balance.',
                            'We coordinate with the issuing bank and the counterparty so documents, timelines, and costs are predictable from the start.',
                            'For recurring transactions, we help standardise the document set so the next issuance does not start from scratch.',
                        ],
                        'heading' => 'Scope',
                        'items' => [
                            'Contract review and secured obligations',
                            'Instrument selection and guarantee structure',
                            'Document preparation and bank terms',
                            'Issuance and renewal support',
                        ],
                    ],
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
                'blocks' => [
                    'id' => [
                        'paragraphs' => [
                            'Perdagangan lintas negara membawa risiko yang tidak muncul di pasar domestik: perbedaan mata uang, waktu pengiriman, kepabeanan, dan kredit pembeli.',
                            'Kami memetakan alur transaksi dari pesanan hingga pembayaran, lalu menempatkan instrumen pembiayaan dan mitigasi pada titik yang paling rentan.',
                            'Pilihan antara pembayaran di muka, letter of credit, dan kredit berjangka mengubah biaya dan risiko secara berbeda untuk penjual dan pembeli.',
                            'Kami menyusun perbandingan tersebut secara tertulis agar keputusan diambil dengan gambaran biaya yang utuh, termasuk biaya bank dan biaya lindung nilai.',
                            'Bila volume transaksi meningkat, struktur yang sama dapat direplikasi dengan penyesuaian pada limit dan jangka waktu.',
                        ],
                        'heading' => 'Cakupan',
                        'items' => [
                            'Pemetaan alur transaksi dan titik risiko',
                            'Struktur pembiayaan ekspor dan impor',
                            'Mitigasi risiko kurs dan risiko pembeli',
                            'Penyiapan dokumen perdagangan dan kepabeanan',
                        ],
                    ],
                    'en' => [
                        'paragraphs' => [
                            'Cross-border trade carries risks that do not appear in the domestic market: currency exposure, shipping timelines, customs, and buyer credit.',
                            'We map the transaction from order to settlement, then place financing and mitigation instruments at the most exposed points.',
                            'Choosing between advance payment, letters of credit, and open credit changes cost and risk differently for buyer and seller.',
                            'We set out that comparison in writing so the decision is made with the full cost picture, including bank charges and hedging costs.',
                            'As volumes grow, the same structure can be replicated with adjustments to limits and tenor.',
                        ],
                        'heading' => 'Scope',
                        'items' => [
                            'Transaction flow and risk point mapping',
                            'Export and import financing structures',
                            'Currency and buyer credit risk mitigation',
                            'Trade and customs documentation',
                        ],
                    ],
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
                'blocks' => [
                    'id' => [
                        'paragraphs' => [
                            'Risiko keuangan jarang datang dari satu sumber. Ia menumpuk dari keputusan operasional, struktur pembiayaan, dan asumsi pasar yang tidak diperbarui.',
                            'Kami memulai dengan inventarisasi eksposur: apa yang dipertaruhkan, seberapa besar, dan seberapa cepat dampaknya terasa.',
                            'Penilaian disusun bersama tim internal, karena risiko yang tidak dipahami pemilik proses tidak akan termitigasi oleh dokumen setebal apa pun.',
                            'Kami membedakan risiko yang perlu dipagari, dipindahkan, dan sekadar diterima, lengkap dengan alasan dan biayanya.',
                            'Hasilnya berupa daftar prioritas yang dapat dipantau berkala, bukan laporan yang berhenti di rak.',
                        ],
                        'heading' => 'Cakupan',
                        'items' => [
                            'Inventarisasi dan penilaian eksposur keuangan',
                            'Pengujian skenario dan analisis sensitivitas',
                            'Penilaian struktur pengendalian internal',
                            'Penyusunan rencana mitigasi dan pemantauan',
                        ],
                    ],
                    'en' => [
                        'paragraphs' => [
                            'Financial risk rarely comes from a single source. It accumulates from operating decisions, financing structures, and market assumptions that are no longer updated.',
                            'We begin with an exposure inventory: what is at stake, how large the exposure is, and how quickly the impact would be felt.',
                            'The assessment is built with the internal team, because a risk its owner does not understand will not be mitigated by any document, however thick.',
                            'We separate risks that must be bounded, transferred, or simply accepted, together with the reasoning and the cost of each choice.',
                            'The output is a priority list that can be monitored periodically, not a report that stops at the shelf.',
                        ],
                        'heading' => 'Scope',
                        'items' => [
                            'Financial exposure inventory and assessment',
                            'Scenario testing and sensitivity analysis',
                            'Internal control structure review',
                            'Mitigation planning and monitoring',
                        ],
                    ],
                ],
            ],
        ];
    }
}
