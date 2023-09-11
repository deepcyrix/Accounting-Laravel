<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefaultSignatory extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id', 'document_type', 'title', 'name', 'position', 'level',
    ];

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function scopeTypeWide($query, $type)
    {
        return $query->where('document_type', $type);
    }
}
