<?php

use App\Data\DTOs\PaginatedResult;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

function makeTestPaginator(int $total, int $perPage, int $currentPage): LengthAwarePaginator
{
    $items = Collection::times($perPage, fn ($i) => ['id' => $i, 'name' => "Item {$i}"]);

    return new LengthAwarePaginator(
        items: $items,
        total: $total,
        perPage: $perPage,
        currentPage: $currentPage,
    );
}

test('fromPaginator maps paginator state into the DTO', function () {
    $paginator = makeTestPaginator(total: 42, perPage: 10, currentPage: 3);

    $result = PaginatedResult::fromPaginator($paginator);

    expect($result->total)->toBe(42)
        ->and($result->perPage)->toBe(10)
        ->and($result->currentPage)->toBe(3)
        ->and($result->lastPage)->toBe(5)
        ->and($result->data)->toHaveCount(10);
});

test('toArray exposes data with meta and links', function () {
    $result = PaginatedResult::fromPaginator(makeTestPaginator(total: 20, perPage: 10, currentPage: 2));

    $array = $result->toArray();

    expect($array['data'])->toHaveCount(10)
        ->and($array['meta'])->toBe([
            'current_page' => 2,
            'last_page' => 2,
            'per_page' => 10,
            'total' => 20,
        ])
        ->and($array['links']['next'])->toBeNull()
        ->and($array['links']['prev'])->not->toBeNull();
});
