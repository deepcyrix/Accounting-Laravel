<?php

namespace App\Models\Scopes;

trait Searchable
{
    /**
     * Search paginated items ordering by ID descending.
     *
     * @param string $search
     * @param int $paginationQuantity
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearchLatestPaginated(
        $query,
        string $search,
        $paginationQuantity = 10
    ) {
        return $query
            ->search($search)
            ->orderBy('updated_at', 'desc')
            ->paginate($paginationQuantity);
    }

    /**
     * Adds a scope to search the table based on the
     * $searchableFields array inside the model.
     *
     * @param $query
     * @param $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        $query->where(function ($query) use ($search) {
            foreach ($this->getSearchableFields() as $field) {
                if ($field === 'id' || $field === 'created_at' || $field === 'updated_at' || $field === 'deleted_at') {
                    continue; // Skip the current iteration if field has 'ambigous' for belongsToMany
                }
                if (str_contains($field, '.')) {
                    $relationArray = explode('.', $field);
                    $query->orwhereHas($relationArray[0], function ($q) use ($relationArray, $search) {
                        $q->where($relationArray[1], 'like', "%{$search}%");
                    })->get();
                }
                // else if(str_contains($field,',')){
                //     $relationArray = explode(',', $field);
                //     $query->orwhereHas($relationArray[0], function ($q) use ($relationArray, $search) {
                //         $q->attribute($search);
                //     })->get();
                // }
                else {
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
    protected function getSearchableFields()
    {
        if (isset($this->searchableFields) && count($this->searchableFields)) {
            return $this->searchableFields[0] === '*'
                ? $this->getAllModelTableFields()
                : $this->searchableFields;
        }

        return $this->getAllModelTableFields();
    }

    /**
     * Gets all fields from Model's table.
     *
     * @return array
     */
    protected function getAllModelTableFields()
    {
        $tableName = $this->getTable();

        return $this->getConnection()
            ->getSchemaBuilder()
            ->getColumnListing($tableName);
    }
}
