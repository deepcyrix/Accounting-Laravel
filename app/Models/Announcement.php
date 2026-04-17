<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Scopes\Searchable;

class Announcement extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $table = 'announcements';
    protected $connection = 'mysql2';

    protected $fillable = [
        'code',
        'title',
        'description',
        'is_active',
        'type',
        'start_time',
        'end_time',
        'date_announced',
        'date_start',
        'creator_id',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'start_time'     => 'datetime',
        'end_time'       => 'datetime',
        'date_announced' => 'date',
        'date_start'     => 'date',
    ];

    protected $searchableFields = [
        'code',
        'title',
        'description',
        'type',
    ];

    public const TYPES = [
        'maintenance' => 'Maintenance',
        'new_feature' => 'New Feature',
        'general'     => 'General',
        'alert'       => 'Alert',
        'update'      => 'Update',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'announcement_organization');
    }

    public function platforms(): BelongsToMany
    {
        return $this->belongsToMany(Platform::class, 'announcement_platform');
    }

    public function dismissedByUsers()
    {
        return $this->belongsToMany(User::class, 'announcement_dismissals')
                    ->withTimestamps();
    }

    // ─── Scope helpers ────────────────────────────────────────────────────────

    /**
     * Global = no org and no platform attached.
     */
    public function getScopeTypeAttribute(): string
    {
        $hasOrgs      = $this->organizations()->exists();
        $hasPlatforms = $this->platforms()->exists();

        if ($hasOrgs && $hasPlatforms) return 'Organization & Platform';
        if ($hasOrgs)                  return 'Organization';
        if ($hasPlatforms)             return 'Platform';
        return 'Global';
    }

    /**
     * An announcement is effectively active when:
     *  - is_active is true
     *  - current date >= date_start (if set)
     *  - current datetime <= end_time (if set)
     */
    public function scopeEffectivelyActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('date_start')
                  ->orWhereDate('date_start', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_time')
                  ->orWhere('end_time', '>=', now());
            });
    }

    // ─── Code generation ─────────────────────────────────────────────────────

    public static function generateCode(): string
    {
        $prefix  = 'AN';
        $datePart = date('ymd');
        $count   = self::withTrashed()->whereYear('created_at', date('Y'))->count();
        $num     = $count + 1;

        return $prefix . $datePart . generateShortUUID() . str_pad($num, 5, '0', STR_PAD_LEFT);
    }

    public function isDismissedByUser(?User $user): bool
    {
        if (!$user) return false;
        
        return $this->dismissedByUsers()
                    ->where('user_id', $user->id)
                    ->exists();
    }

    public static function getDismissedIdsForUser(?User $user): array
    {
        if (!$user) return [];
        
        return static::whereHas('dismissedByUsers', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->pluck('id')->toArray();
    }
}
