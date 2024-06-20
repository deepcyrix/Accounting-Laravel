<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * Search paginated items ordering by updated_at descending.
     *
     * @param Builder $query
     * @param string $search
     * @param int $paginationQty
     * @return Builder
     */
    public function scopeSearchLatestPaginated(Builder $query, string $search, int $paginationQty = 10): Builder
    {
        return $query
            ->search($search)
            ->orderBy('updated_at', 'desc')
            ->paginate($paginationQty);
    }

    /**
     * Adds a scope to search the table based on the
     * $searchableFields array inside the model.
     *
     * @param Builder $query
     * @param string $search
     * @return Builder
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $query->where(function ($query) use ($search) {
            foreach ($this->getSearchableFields() as $field) {
                if (in_array($field, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                    continue; // Skip certain fields
                }
                if (str_contains($field, '.')) {
                    $relationArray = explode('.', $field);
                    $query->orWhereHas($relationArray[0], function ($q) use ($relationArray, $search) {
                        $q->where($relationArray[1], 'like', "%{$search}%");
                    });
                } else {
                    $query->orWhere($field, 'like', "%{$search}%");
                }
            }
        });

        return $query;
    }

    /**
     * Returns the searchable fields. If $searchableFields is undefined,
     * or is an empty array, or its first element is '*', it will search
     * in all table fields.
     *
     * @return array
     */
    protected function getSearchableFields(): array
    {
        if (isset($this->searchableFields) && count($this->searchableFields)) {
            return $this->searchableFields[0] === '*'
                ? $this->getAllModelTableFields()
                : $this->searchableFields;
        }

        return $this->getAllModelTableFields();
    }

    /**
     * Gets all fields from the model's table.
     *
     * @return array
     */
    protected function getAllModelTableFields(): array
    {
        $tableName = $this->getTable();

        return $this->getConnection()
            ->getSchemaBuilder()
            ->getColumnListing($tableName);
    }
}
