<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefaultSignatory extends Model
{
    use HasFactory;
    use OrganizationTrait;

    protected $fillable = [
        'organization_id', 'document_type', 'title', 'name', 'position', 'level',
    ];

    public function scopeTypeWide($query, $type)
    {
        return $query->where('document_type', $type);
    }
}
