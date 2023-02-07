<?php

namespace App\Models\Outflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class BudgetAllocation extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
