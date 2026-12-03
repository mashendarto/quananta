<?php

namespace App\Enums;

/**
 * Generic status enum for entities.
 */
enum Status: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case ARCHIVED = 'archived';
    case REJECTED = 'rejected';

    /**
     * Get the Indonesian label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::PENDING => 'Menunggu',
            self::ACTIVE => 'Aktif',
            self::INACTIVE => 'Tidak Aktif',
            self::ARCHIVED => 'Diarsipkan',
            self::REJECTED => 'Ditolak',
        };
    }

    /**
     * Get the Tailwind CSS color class for the status badge.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-gray-100 text-gray-800',
            self::PENDING => 'bg-yellow-100 text-yellow-800',
            self::ACTIVE => 'bg-green-100 text-green-800',
            self::INACTIVE => 'bg-gray-100 text-gray-800',
            self::ARCHIVED => 'bg-blue-100 text-blue-800',
            self::REJECTED => 'bg-red-100 text-red-800',
        };
    }

    /**
     * Check if the status is considered "published/active".
     */
    public function isPublished(): bool
    {
        return in_array($this, [self::ACTIVE, self::ARCHIVED]);
    }
}
