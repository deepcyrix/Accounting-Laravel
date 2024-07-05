<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * Search paginated items ordering by updated_at descending.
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
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $searchTerms = $this->getSearchTerms($search);

        $query->where(function ($query) use ($searchTerms) {
            foreach ($searchTerms as $term) {
                $query->where(function ($query) use ($term) {
                    foreach ($this->getSearchableFields() as $field) {
                        if (str_contains($field, '.')) {
                            $relationArray = explode('.', $field);
                            $query->orWhereHas($relationArray[0], function ($q) use ($relationArray, $term) {
                                $q->where($relationArray[1], 'like', "%{$term}%");
                            });
                        } else {
                            $query->orWhere($field, 'like', "%{$term}%");
                        }
                    }
                });
            }
        });

        return $query;
    }

    /**
     * Returns the searchable fields. If $searchableFields is undefined,
     * or is an empty array, or its first element is '*', it will search
     * in all table fields.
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
     */
    protected function getAllModelTableFields(): array
    {
        $tableName = $this->getTable();

        return $this->getConnection()
            ->getSchemaBuilder()
            ->getColumnListing($tableName);
    }

    /**
     * Splits the search string into individual search terms.
     */
    protected function getSearchTerms(?string $search): array
    {
        return array_filter(array_map('trim', explode(' ', $search)));
    }
}
