<?php

namespace App\Models\Funds;

use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class Custodian extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'name',
        'position',
        'email',
        'contact_num',
        'creator_id',
    ];

    protected $searchableFields = ['*'];

    public $sortable = [
        'organization_id',
        'name',
        'position',
        'email',
        'contact_num',
        'code',
        'created_at',
        'creator_id',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function accounts()
    {
        return $this->hasMany(FundAccount::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->accounts()->delete();
        });

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'CSD');
            });
        });
    }
}
