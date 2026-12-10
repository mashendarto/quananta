<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo bilingual team content.
 *
 * Not registered in DatabaseSeeder — run explicitly when demo data is needed:
 *   php artisan db:seed --class=TeamMemberContentSeeder
 */
class TeamMemberContentSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');

        if ($authorId === null) {
            $this->command?->warn('TeamMemberContentSeeder: no user found, skipping.');

            return;
        }

        $members = [
            [
                'slug' => 'budi-santoso',
                'name' => 'Budi Santoso',
                'role' => ['id' => 'Managing Partner', 'en' => 'Managing Partner'],
                'bio' => [
                    'id' => 'Memimpin praktik pembiayaan terstruktur dengan pengalaman lebih dari 20 tahun di perbankan korporasi dan pasar modal.',
                    'en' => 'Leads the structured finance practice with over 20 years of experience in corporate banking and capital markets.',
                ],
            ],
            [
                'slug' => 'aulia-rahayu',
                'name' => 'Aulia Rahayu',
                'role' => ['id' => 'Chief Financing Officer', 'en' => 'Chief Financing Officer'],
                'bio' => [
                    'id' => 'Spesialis pembiayaan proyek dan kemitraan bank, menangani transaksi infrastruktur dan energi terbarukan.',
                    'en' => 'Project finance and bank partnership specialist covering infrastructure and renewable energy transactions.',
                ],
            ],
            [
                'slug' => 'citra-dewi',
                'name' => 'Citra Dewi',
                'role' => ['id' => 'Senior Credit Analyst', 'en' => 'Senior Credit Analyst'],
                'bio' => [
                    'id' => 'Menganalisis portofolio kredit dan merancang kebijakan risiko untuk lembaga keuangan dan korporasi.',
                    'en' => 'Analyzes credit portfolios and designs risk policy for financial institutions and corporates.',
                ],
            ],
            [
                'slug' => 'dewi-lestari',
                'name' => 'Dewi Lestari',
                'role' => ['id' => 'Advisory Partner', 'en' => 'Advisory Partner'],
                'bio' => [
                    'id' => 'Mendampingi klien dalam restrukturisasi utang, tata kelola keuangan, dan perencanaan pertumbuhan.',
                    'en' => 'Advises clients on debt restructuring, financial governance, and growth planning.',
                ],
            ],
        ];

        foreach ($members as $attributes) {
            TeamMember::query()->updateOrCreate(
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
