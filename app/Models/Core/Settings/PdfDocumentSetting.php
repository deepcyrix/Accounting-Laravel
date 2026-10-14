<?php

namespace App\Models\Core\Settings;

use App\Models\Core\Category;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PdfDocumentSetting extends Model
{
    protected $fillable = [
        'code',
        'organization_id',
        'document_type',
        'category_ids',
        'show_document_stamp',
        'hide_document_id',
        'show_prepared_by',
        'show_reviewed_by',
        'show_approved_by',
        'show_received_by',
        'show_manual_approver',
        'creator_id',
    ];

    protected $casts = [
        'category_ids' => 'array',
        'show_document_stamp' => 'boolean',
        'hide_document_id' => 'boolean',
        'show_prepared_by' => 'boolean',
        'show_reviewed_by' => 'boolean',
        'show_approved_by' => 'boolean',
        'show_received_by' => 'boolean',
        'show_manual_approver' => 'boolean',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function selectedParentCategories()
    {
        return Category::where('organization_id', $this->organization_id)
            ->whereNull('parent_id')
            ->whereIn('id', $this->category_ids ?? []);
    }

    public function scopeForOrganization($query, int $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    public function scopeForDocumentType($query, string $documentType)
    {
        return $query->where('document_type', $documentType);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'PDS', false);
            });
        });
    }
}
