<?php

namespace App\Models\Inflows;

use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EmailHistory extends Model
{
    use HasFactory;
    use OrganizationTrait;

    protected $casts = [
        'receiver' => 'array',
        'cc_receiver' => 'array',
        'bcc_receiver' => 'array',
    ];

    protected $fillable = [
        'code',
        'organization_id',
        'template',
        'subject',
        'receiver',
        'cc_receiver',
        'bcc_receiver',
        'date',
        'invoice_id',
        'status',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'IEH', false);
            });
        });
    }

}
