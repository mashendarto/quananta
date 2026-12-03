<?php

namespace App\Data\DTOs;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Standardized paginated result DTO for API responses.
 *
 * @template T
 */
readonly class PaginatedResult
{
    /**
     * @param  Collection<int, T>  $data
     */
    public function __construct(
        public Collection $data,
        public int $currentPage,
        public int $lastPage,
        public int $perPage,
        public int $total,
        public ?string $nextPageUrl,
        public ?string $prevPageUrl,
    ) {}

    /**
     * Create from Laravel paginator.
     *
     * @template T
     * @param  LengthAwarePaginator<int, T>  $paginator
     * @return PaginatedResult<T>
     */
    public static function fromPaginator(LengthAwarePaginator $paginator): self
    {
        return new self(
            data: $paginator->getCollection(),
            currentPage: $paginator->currentPage(),
            lastPage: $paginator->lastPage(),
            perPage: $paginator->perPage(),
            total: $paginator->total(),
            nextPageUrl: $paginator->nextPageUrl(),
            prevPageUrl: $paginator->previousPageUrl(),
        );
    }

    /**
     * Convert to array for API response.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'data' => $this->data->toArray(),
            'meta' => [
                'current_page' => $this->currentPage,
                'last_page' => $this->lastPage,
                'per_page' => $this->perPage,
                'total' => $this->total,
            ],
            'links' => [
                'next' => $this->nextPageUrl,
                'prev' => $this->prevPageUrl,
            ],
        ];
    }
}