<?php

namespace App\Models\Core;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Kalnoy\Nestedset\NodeTrait;
use Kyslik\ColumnSortable\Sortable;

class ChartAccount extends Model
{
    use HasFactory;
    use NodeTrait;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'code',
        'account_code',
        'slug_name',
        'label_name',
        'description',
        'account_type',
        // 'color',
        'parent_id',

        // 'lft',
        // 'rgt'
    ];

    public function getDisplayCodeAttribute(): string
    {
        return $this->account_code ?: '';
    }

    /**
     * Each organization owns its own nested-set tree inside the shared table,
     * so nested-set operations must stay inside the organization scope.
     */
    protected function getScopeAttributes()
    {
        return ['organization_id'];
    }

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
            'asset' => 1000,
            'liability' => 2000,
            'equity' => 3000,
            'sales',
            'revenue' => 4000,
            'expenses' => 5000,
            default => 9999, // fallback category
        };
    }

    public function hasPostedJournalEntries(): bool
    {
        $accountIds = $this->descendants()->pluck('id')->push($this->id);

        return JournalEntryLine::whereIn('chart_of_account_id', $accountIds)
            ->whereHas('journalEntry', function ($query) {
                $query->whereHas('latestStatus', function ($statusQuery) {
                    $statusQuery->where('name', 'Posted');
                });
            })
            ->exists();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {

                $model->code = generateChartAccountCode($model);
            });
        });

        static::deleting(function ($model) {
            if ($model->hasPostedJournalEntries()) {
                throw ValidationException::withMessages([
                    'message' => "Archiving failed: this account/group is referenced in at least one Journal Entry that has already been posted.\n- {$model->label_name}",
                ]);
            }
        });
    }
}
