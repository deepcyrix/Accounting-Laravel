<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Rinvex\Categories\Models\Category as RinvexCategory;

class Category extends RinvexCategory
{
    use Searchable;

    protected $searchableFields = ['*'];
}
