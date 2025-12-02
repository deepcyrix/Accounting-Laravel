<?php

namespace App\Models\Core;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Kalnoy\Nestedset\NodeTrait;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Validation\ValidationException;

class ChartAccount extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;
    use SoftDeletes;
    use NodeTrait;

    protected $fillable = [
        'organization_id',
        'code',
        'slug_name',
        'label_name',
        'description',
        // 'color',
        'parent_id',

        // 'lft',
        // 'rgt'
    ];

    public function rootParent(): static
    {
        return $this->parent ? $this->parent->rootParent() : $this;
    }

    public function childrens()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function journalEntryLines()
    {
        return $this->hasMany(JournalEntryLine::class, 'chart_of_account_id');
    }

    /**
     * Morph Relationships
     */
    public function categorizable()
    {
        return $this->morphTo();
    }

    public function getRootCategoryCode($root_label = null)
    {
        $label_name = $this->ancestors()->first()->label_name ?? $root_label;

        return match (strtolower($label_name)) {
            'asset'     => 1000,
            'liability' => 2000,
            'equity'    => 3000,
            'sales', 
            'revenue'   => 4000,
            'expenses'   => 5000,
            default     => 9999, // fallback category
        };
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {

                $model->code = generateChartAccountCode($model);
            });
        });

        static::deleting(function($model){
            if (method_exists($model, 'descendantsAndSelf')) {
                $ids = $model->descendantsAndSelf()->pluck('id');
            } else {
                $ids = $model->descendants()->pluck('id');
                $ids->push($model->id);
            }

            $lines = JournalEntryLine::with('journalEntry.latestStatus')
                ->whereIn('chart_of_account_id', $ids)
                ->get()
                ->filter(function ($line) {
                    return optional($line->journalEntry?->latestStatus)->name === 'Posted';
                });

            if ($lines->count() > 0) {
                throw ValidationException::withMessages(['message' => 'Archiving failed: this account/group is referenced in at least one Journal Entry that has already been posted.']);
            }
        });
    }
}
