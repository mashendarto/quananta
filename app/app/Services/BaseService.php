<?php

namespace App\Services;

use App\Contracts\Repositories\RepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Base service class providing common business logic operations.
 *
 * @template TRepository of RepositoryInterface
 * @template TModel of Model
 */
abstract class BaseService
{
    /**
     * @var TRepository
     */
    protected RepositoryInterface $repository;

    /**
     * @var array<string> Attributes that can be mass assigned
     */
    protected array $fillable = [];

    /**
     * @var array<string> Attributes that should be hidden from arrays
     */
    protected array $hidden = [];

    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all records with filtering and pagination.
     */
    public function all(array $filters = [], int $perPage = 15, ?array $sort = null): LengthAwarePaginator
    {
        return $this->repository->all($filters, $perPage, $sort);
    }

    /**
     * Get all records as a collection (no pagination).
     */
    public function getAll(array $filters = [], ?array $sort = null): Collection
    {
        return $this->repository->getAll($filters, $sort);
    }

    /**
     * Find a record by ID.
     */
    public function find(int|string $id): ?Model
    {
        return $this->repository->find($id);
    }

    /**
     * Find a record by ID or throw exception.
     */
    public function findOrFail(int|string $id): Model
    {
        return $this->repository->findOrFail($id);
    }

    /**
     * Create a new record.
     */
    public function create(array $data): Model
    {
        $validated = $this->validateCreate($data);

        return $this->repository->create($validated);
    }

    /**
     * Update a record.
     */
    public function update(int|string $id, array $data): Model
    {
        $validated = $this->validateUpdate($id, $data);

        return $this->repository->update($id, $validated);
    }

    /**
     * Delete a record.
     */
    public function delete(int|string $id): bool
    {
        $this->authorizeDelete($id);

        return $this->repository->delete($id);
    }

    /**
     * Check if a record exists.
     */
    public function exists(int|string $id): bool
    {
        return $this->repository->exists($id);
    }

    /**
     * Validate data for creation.
     */
    protected function validateCreate(array $data): array
    {
        return $this->filterFillable($data);
    }

    /**
     * Validate data for update.
     */
    protected function validateUpdate(int|string $id, array $data): array
    {
        return $this->filterFillable($data);
    }

    /**
     * Filter data to only include fillable attributes.
     */
    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }

        return array_intersect_key($data, array_flip($this->fillable));
    }

    /**
     * Authorize delete operation (override in child classes).
     */
    protected function authorizeDelete(int|string $id): void
    {
        // Override to add authorization logic
    }

    /**
     * Get the underlying repository.
     */
    public function getRepository(): RepositoryInterface
    {
        return $this->repository;
    }
}
