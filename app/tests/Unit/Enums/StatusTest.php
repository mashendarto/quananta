<?php

use App\Enums\Status;

test('status labels are localized in Indonesian', function (Status $status, string $expected) {
    expect($status->label())->toBe($expected);
})->with([
    'draft' => [Status::DRAFT, 'Draf'],
    'pending' => [Status::PENDING, 'Menunggu'],
    'active' => [Status::ACTIVE, 'Aktif'],
    'inactive' => [Status::INACTIVE, 'Tidak Aktif'],
    'archived' => [Status::ARCHIVED, 'Diarsipkan'],
    'rejected' => [Status::REJECTED, 'Ditolak'],
]);

test('active status is considered published', function () {
    expect(Status::ACTIVE->isPublished())->toBeTrue()
        ->and(Status::ARCHIVED->isPublished())->toBeTrue()
        ->and(Status::DRAFT->isPublished())->toBeFalse()
        ->and(Status::PENDING->isPublished())->toBeFalse()
        ->and(Status::REJECTED->isPublished())->toBeFalse()
        ->and(Status::INACTIVE->isPublished())->toBeFalse();
});

test('every status has a non-empty badge color and label', function () {
    foreach (Status::cases() as $status) {
        expect($status->badgeColor())->toContain('bg-')
            ->and($status->badgeColor())->toContain('text-')
            ->and($status->label())->not->toBeEmpty()
            ->and($status->value)->not->toBeEmpty();
    }
});
