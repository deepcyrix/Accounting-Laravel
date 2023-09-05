<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class ExportRequest extends Model
{
    use HasFactory;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'organization_id', 'user_id',
        'modules', 'start_date', 'end_date',
        'status', 'file_path', 'start_time', 'end_time',
        'filesize'
    ];

    protected $searchableFields = [];

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
