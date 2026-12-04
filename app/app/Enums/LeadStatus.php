<?php

namespace App\Enums;

enum LeadStatus: string
{
    case NEW = 'new';
    case CONTACTED = 'contacted';
    case QUALIFIED = 'qualified';
    case PROPOSAL = 'proposal';
    case WON = 'won';
    case LOST = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'Baru',
            self::CONTACTED => 'Dihubungi',
            self::QUALIFIED => 'Terkualifikasi',
            self::PROPOSAL => 'Proposal',
            self::WON => 'Menang',
            self::LOST => 'Kalah',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::NEW => 'bg-blue-100 text-blue-800',
            self::CONTACTED => 'bg-yellow-100 text-yellow-800',
            self::QUALIFIED => 'bg-purple-100 text-purple-800',
            self::PROPOSAL => 'bg-orange-100 text-orange-800',
            self::WON => 'bg-green-100 text-green-800',
            self::LOST => 'bg-red-100 text-red-800',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return array_column(self::cases(), 'label');
    }
}
