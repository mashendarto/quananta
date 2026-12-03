<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Base repository interface defining common CRUD operations.
 *
 * @template TModel of Model
 */
interface RepositoryInterface
{
    /**
     * Get all records with optional filtering, sorting and pagination.
     */
    public function all(array $filters = [], int $perPage = 15, ?array $sort = null): LengthAwarePaginator;

    /**
     * Get all records as a collection (no pagination).
     *
     * @return Collection<int, Model>
     */
    public function getAll(array $filters = [], ?array $sort = null): Collection;

    /**
     * Find a record by its primary key.
     */
    public function find(int|string $id): ?Model;

    /**
     * Find a record by its primary key or throw an exception.
     */
    public function findOrFail(int|string $id): Model;

    /**
     * Create a new record.
     */
    public function create(array $data): Model;

    /**
     * Update a record by its primary key.
     */
    public function update(int|string $id, array $data): Model;

    /**
     * Delete a record by its primary key.
     */
    public function delete(int|string $id): bool;

    /**
     * Check if a record exists.
     */
    public function exists(int|string $id): bool;

    /**
     * Get the underlying Eloquent model class.
     */
    public function getModelClass(): string;
}
