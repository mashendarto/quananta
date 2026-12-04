<?php

use App\Enums\LeadStatus;

it('lead status labels are localized in Indonesian', function () {
    $this->assertSame('Baru', LeadStatus::NEW->label());
    $this->assertSame('Dihubungi', LeadStatus::CONTACTED->label());
    $this->assertSame('Terkualifikasi', LeadStatus::QUALIFIED->label());
    $this->assertSame('Proposal', LeadStatus::PROPOSAL->label());
    $this->assertSame('Menang', LeadStatus::WON->label());
    $this->assertSame('Kalah', LeadStatus::LOST->label());
});

it('every lead status has a non-empty badge color, label, and value', function () {
    foreach (LeadStatus::cases() as $status) {
        $this->assertStringContainsString('bg-', $status->badgeColor());
        $this->assertStringContainsString('text-', $status->badgeColor());
        $this->assertNotEmpty($status->label());
        $this->assertNotEmpty($status->value);
    }
});
