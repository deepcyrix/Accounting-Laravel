<?php

namespace App\Models\Inflows;

use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DebitNoteItem extends Model
{
    use HasFactory, OrganizationTrait, Searchable;


    protected $fillable = [
        'code',
        'item',
        'organization_id',
        'invoice_id',
        'debit_note_id',
        'quantity',
        'unit_cost',
        'total',
        'description',
        'item_id',
    ];

    protected $searchableFields = ['*'];

    public function debitNote()
    {
        return $this->belongsTo(DebitNote::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'DN', false);
            });
        });

        static::deleting(function ($model) {});
    }
}
