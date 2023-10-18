<?php

namespace App\Models\Inflows;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'organization_id',
        'project_id',
        'name',
        'category',
        'amount',
        'unit',
        'duration',
        'kind',
        'vat_type',
        'availability',
        'description',
        'created_by',
        'modified_by'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modifier()
    {
        return $this->belongsTo(User::class, 'modified_by');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function breakdowns()
    {
        return $this->hasMany(ServiceItemBreakdown::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
