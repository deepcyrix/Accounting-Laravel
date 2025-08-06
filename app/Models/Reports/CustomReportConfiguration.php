<?php

namespace App\Models\Reports;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Kyslik\ColumnSortable\Sortable;

class CustomReportConfiguration extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'custom_report_id',
        'key',
        'value',
        'value_type',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(CustomReport::class, 'custom_report_id');
    }

    public function getValueAttribute($value)
    {
        return $this->value_type === 'json' ? json_decode($value, true) : $value;
    }
}
