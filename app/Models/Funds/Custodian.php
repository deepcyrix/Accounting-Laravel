<?php

namespace App\Models\Funds;

use App\Models\Organization;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class Custodian extends Model
{
    use HasFactory;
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

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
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
            $baseCode = 'CSD' . date('ymd');
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });
    }
}
