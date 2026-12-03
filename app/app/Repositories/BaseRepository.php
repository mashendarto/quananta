<?php

namespace App\Repositories;

use App\Contracts\Repositories\RepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Base repository implementation providing common CRUD operations.
 *
 * @template TModel of Model
 */
abstract class BaseRepository implements RepositoryInterface
{
    /**
     * @var class-string<Model>
     */
    protected string $modelClass;

    /**
     * @var array<string, string> Map of filter keys to model attributes/relationships
     */
    protected array $filterMap = [];

    /**
     * @var array<string> Default eager loaded relationships
     */
    protected array $with = [];

    /**
     * @var array<string> Default sorting
     */
    protected array $defaultSort = ['created_at' => 'desc'];

    public function __construct()
    {
        $this->modelClass = $this->getModelClass();
    }

    /**
     * Get the base query builder with default eager loading.
     */
    protected function query(): Builder
    {
        return $this->modelClass::query()->with($this->with);
    }

    /**
     * Apply filters to the query.
     */
    protected function applyFilters(Builder $query, array $filters): Builder
    {
        foreach ($filters as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $column = $this->filterMap[$key] ?? $key;

            if (is_array($value)) {
                $query->whereIn($column, $value);
            } elseif (str_ends_with($key, '_min')) {
                $column = str_replace('_min', '', $key);
                $column = $this->filterMap[$column] ?? $column;
                $query->where($column, '>=', $value);
            } elseif (str_ends_with($key, '_max')) {
                $column = str_replace('_max', '', $key);
                $column = $this->filterMap[$column] ?? $column;
                $query->where($column, '<=', $value);
            } elseif (str_contains($key, '_')) {
                // Handle relationship filters like 'category.name'
                $query->whereHas(explode('.', $key)[0], function ($q) use ($key, $value) {
                    $attr = explode('.', $key)[1] ?? $key;
                    $q->where($attr, 'LIKE', "%{$value}%");
                });
            } else {
                $query->where($column, 'LIKE', "%{$value}%");
            }
        }

        return $query;
    }

    /**
     * Apply sorting to the query.
     */
    protected function applySort(Builder $query, ?array $sort = null): Builder
    {
        $sort = $sort ?? $this->defaultSort;

        foreach ($sort as $column => $direction) {
            $query->orderBy($column, $direction);
        }

        return $query;
    }

    /**
     * {@inheritDoc}
     */
    public function all(array $filters = [], int $perPage = 15, ?array $sort = null): LengthAwarePaginator
    {
        $query = $this->query();

        $query = $this->applyFilters($query, $filters);
        $query = $this->applySort($query, $sort);

        return $query->paginate($perPage);
    }

    /**
     * {@inheritDoc}
     */
    public function find(int|string $id): ?Model
    {
        return $this->query()->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function findOrFail(int|string $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Model
    {
        return $this->modelClass::create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function update(int|string $id, array $data): Model
    {
        $model = $this->findOrFail($id);
        $model->update($data);

        return $model->fresh();
    }

    /**
     * {@inheritDoc}
     */
    public function delete(int|string $id): bool
    {
        $model = $this->findOrFail($id);

        return $model->delete();
    }

    /**
     * {@inheritDoc}
     */
    public function exists(int|string $id): bool
    {
        return $this->modelClass::query()->whereKey($id)->exists();
    }

    /**
     * {@inheritDoc}
     */
    abstract public function getModelClass(): string;

    /**
     * Get a collection of all records (no pagination).
     */
    public function getAll(array $filters = [], ?array $sort = null): Collection
    {
        $query = $this->query();
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySort($query, $sort);

        return $query->get();
    }

    /**
     * Find first record matching filters.
     */
    public function firstWhere(array $filters): ?Model
    {
        $query = $this->query();
        $query = $this->applyFilters($query, $filters);

        return $query->first();
    }

    /**
     * Find first record matching filters or throw exception.
     */
    public function firstWhereOrFail(array $filters): Model
    {
        $query = $this->query();
        $query = $this->applyFilters($query, $filters);

        return $query->firstOrFail();
    }

    /**
     * Get count of records matching filters.
     */
    public function count(array $filters = []): int
    {
        $query = $this->query();
        $query = $this->applyFilters($query, $filters);

        return $query->count();
    }
}
