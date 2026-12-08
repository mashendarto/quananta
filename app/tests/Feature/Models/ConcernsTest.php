<?php

use App\Enums\Status;
use App\Models\Page;
use App\Models\Service;

test('content status scopes and predicates agree with the stored status', function () {
    $draft = Service::factory()->create(['status' => Status::DRAFT->value]);
    $active = Service::factory()->create(['status' => Status::ACTIVE->value]);
    $archived = Service::factory()->create(['status' => Status::ARCHIVED->value]);

    expect(Service::query()->draft()->pluck('id')->all())->toBe([$draft->id])
        ->and(Service::query()->published()->pluck('id')->all())->toBe([$active->id])
        ->and(Service::query()->archived()->pluck('id')->all())->toBe([$archived->id])
        ->and($draft->isDraft())->toBeTrue()
        ->and($draft->isPublished())->toBeFalse()
        ->and($archived->isArchived())->toBeTrue()
        ->and($archived->isDraft())->toBeFalse()
        ->and($active->isPublished())->toBeTrue()
        ->and($active->isArchived())->toBeFalse();
});

test('ordering scope sorts by sort_order and the next order follows the maximum', function () {
    $third = Page::factory()->create(['sort_order' => 30]);
    $first = Page::factory()->create(['sort_order' => 10]);
    $second = Page::factory()->create(['sort_order' => 20]);

    expect(Page::query()->ordered()->pluck('id')->all())->toBe([
        $first->id,
        $second->id,
        $third->id,
    ])->and($third->getNextSortOrder())->toBe(31);
});
