<?php

namespace App\Helpers;

use App\Models\Core\Category;

class CategoryHelper
{
    public function getParentCategoryColumns(int $organization_id)
    {
        $parents = Category::query()
            ->where('organization_id', $organization_id)
            ->defaultOrder()
            ->get()
            ->toTree();

        $columns = collect();

        foreach ($parents as $node) {
            if ($node->children->isNotEmpty()) {
                $columns->put($node->id, $node->name);
            }

            $this->collectParentChildren($node, $columns);
        }

        return $columns->toArray();
    }

    public function mapEntryCategories($rows, $parentColumns)
    {
        foreach ($rows as $row) {

            // Initialize all parent columns with dash
            $mapped = [];

            foreach ($parentColumns as $parentId => $parentName) {
                $mapped[$parentId] = '-';
            }

            // For every ancestor in lineage that is also a parent column,
            foreach ($row->categories as $category) {

                // Full lineage from root to current category
                $lineage = $category->ancestors
                    ->push($category)
                    ->values();

                foreach ($lineage as $index => $node) {

                    if (!array_key_exists($node->id, $mapped)) {
                        continue;
                    }

                    // Get ONLY the immediate child under this parent
                    $child = $lineage->get($index + 1);

                    if (!$child) {
                        continue;
                    }

                    $value = $child->name;

                    if ($mapped[$node->id] === '-') {
                        $mapped[$node->id] = $value;
                    }
                }
            }

            $row->categoryColumns = $mapped;
        }

        return $rows;
    }

    protected function collectParentChildren($node, &$columns)
    {
        foreach ($node->children as $child) {
            if ($child->children->isNotEmpty()) {
                $columns->put($child->id, $child->name);
            }

            $this->collectParentChildren($child, $columns);
        }
    }

    /**
     * Calculate the maximum depth of any category tree. Level approach
     */
    public function getMaxCategoryDepth($items)
    {
        $maxDepth = 0;

        foreach ($items as $item) {
            foreach ($item->categories as $category) {
                $depth = $category->ancestors->count();
                $maxDepth = max($maxDepth, $depth);
            }
        }

        return $maxDepth;
    }
}
