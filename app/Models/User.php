<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use App\Notifications\CustomResetPasswordNotification;
use App\Notifications\CustomVerifyEmailNotification;
use App\Services\UserOnlineStatusManager;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Infinitypaul\LaravelPasswordHistoryValidation\Traits\PasswordHistoryTrait;
use Kyslik\ColumnSortable\Sortable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use HasRoles;

    // use LogsActivity;
    use Notifiable;
    use PasswordHistoryTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use TwoFactorAuthenticatable;

    protected $connection = 'mysql2';

    protected $fillable = [
        'active_organization_id',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'email',
        'password',
        'password_changed_at',
        'avatar',
        'uuid',
        'phone',
        'birthday',
        'status',
        'bio',
        'last_seen',
        'type',
        'is_active',
    ];

    protected $searchableFields = ['*'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_changed_at' => 'datetime',
        'birthday' => 'date',
        'last_seen' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $dates = ['last_login_at', 'email_verified_at', 'deleted_at'];

    protected $appends = ['full_name', 'role'];

    // public function getActivitylogOptions(): LogOptions
    // {
    //     return LogOptions::defaults()
    //     ->setDescriptionForEvent(fn (string $eventName) => "This user has been {$eventName} by " . $this->full_name)
    //     ->useLogName('users')
    //     ->logOnly(['first_name', 'middle_name', 'last_name', 'suffix', 'email', 'phone', 'telephone', 'bio', 'last_login_at', 'email_verified_at', 'password_changed_at'])
    //     ->dontLogIfAttributesChangedOnly(['password', 'remember_token'])
    //     ->logOnlyDirty();
    // }

    public function setPhoneAttribute($value)
    {
        $this->attributes['phone'] = $value ?? null;
    }

    public function getRoleAttribute()
    {
        return $this->getRoleNames()->first();
    }

    public function getFullNameAttribute()
    {
        return $this->isVerifiedClient() ? $this->getFullNameLong() : $this->getFullNameShort();
    }

    public function isVerifiedClient()
    {
        return $this->hasVerifiedEmail();
    }

    public function getFullNameLong()
    {
        return $this->middle_name ? $this->first_name.' '.$this->middle_name.' '.$this->last_name : $this->getFullNameShort();
    }

    public function getFullNameShort()
    {
        return $this->first_name.' '.$this->last_name;
    }

    public function getActiveOrgIdAttribute()
    {
        return $this->setting()->organization->id;
    }

    public function getActiveOrganizationNameAttribute()
    {
        return $this->organization->name;
    }

    public function scopeOrganizationWide($query, $orgId = null)
    {
        return $query->where('active_organization_id', $orgId ?? $this->active_organization_id);
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'active_organization_id', 'id');
    }

    public function timezones()
    {
        return $this->belongsToMany(Timezone::class);
    }

    public function organizations()
    {
        return $this->belongsToMany(Organization::class);
    }

    public function platforms()
    {
        return $this->belongsToMany(Platform::class);
    }

    /**
     * This function overides the default function
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmailNotification);
    }

    public function frole()
    {
        return $this->getRoleNames()->first();
    }

    public function initialName()
    {
        $first = substr($this->first_name, 0, 1);
        $last = substr($this->last_name, 0, 1);

        return $first.''.$last;
    }

    public function getLastSeenText()
    {
        $lastSeen = $this->last_seen;

        return Carbon::parse($lastSeen)->diffForHumans();
    }

    public function isOnline()
    {
        return UserOnlineStatusManager::isUserOnline($this->id);
    }

    public static function getUserOnlineStatus($userId)
    {
        $user = self::findOrFail($userId);

        return [
            'status' => $user->isOnline() ? 'online' : 'offline',
            'lastSeenText' => $user->getLastSeenText(),
        ];
    }

    public function setUserOnlineStatus()
    {
        UserOnlineStatusManager::setUserOnlineStatus($this->id);
    }

    public function setUserOfflineStatus()
    {
        UserOnlineStatusManager::setUserOfflineStatus($this->id);
    }

    public function notifications()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->latest();
    }

    public function notificationsOver()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable');
    }

    public function approvables()
    {
        return $this->hasMany(Approvable::class, 'creator_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function userPosition()
    {
        return $this->hasOne(UserPosition::class);
    }


    /**
     * Custom Activity Log for each Columns
     * 
     * @param array $original
     * @param int $organization
     * @param array $originalRoles
     */ 
    public function updateColumns($original, $organization, $originalRoles)
    {
        $changes = collect($this->getChanges())
            ->only([
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'phone',
                'bio',
                'birthday',
                // Add Columns not to be recorded
            ]);
        
        $oldValues = collect($original)->only([
            'first_name',
            'middle_name',
            'last_name',
            'email',
            'phone',
            'bio',
            'birthday',
        ]);

        // Retrieve the updated permissions
        $updatedRoles = $this->roles->pluck('name')->toArray();

        $addedRoles = array_diff($updatedRoles, $originalRoles);  // New permissions not in old
        $revokedRoles = array_diff($originalRoles, $updatedRoles); // Old permissions no longer in new

        if ($changes->isNotEmpty() || !empty($addedRoles) || !empty($revokedRoles)) {
            activity()
                ->performedOn($this)
                ->useLog($this->getTable())
                ->causedBy(auser())
                ->withProperties([
                    'organization_id' => $organization,
                    'column' => class_basename($this),
                    'old' => $oldValues, // Capture old values for changed attributes
                    'new' => $changes, // Get only the changed attributes
                    'added_permissions' => $addedRoles,  // Only added permissions
                    'revoked_permissions' => $revokedRoles,  // Only revoked permissions
                ])
                ->event('updated')
                ->log('updated');
        }
    }

    /**
     * Custom Activity Log for Role Model "remove" event in organization
     * 
     */ 
    public function removeLog($organization)
    {
        $attributes = collect($this->getAttributes())
            ->only([
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'phone',
                'bio',
                'birthday',
                // Add Columns not to be recorded
            ]);
        activity('removed')
            ->performedOn($this)
            ->useLog($this->getTable())
            ->causedBy(auser())
            ->event('removed')
            ->withProperties([
                'organization_id' => $organization,
                'column' => class_basename( $this),
                'new' => null,
                'old' => $attributes,
            ])
            ->log('removed');
    }

    /**
     * Custom Activity Log for Role Model "deactivate" event in organization
     * 
     */ 
    public function deactivateLog($organization)
    {
        $attributes = collect($this->getAttributes())
            ->only([
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'phone',
                'bio',
                'birthday',
                // Add Columns not to be recorded
            ]);
        activity('deactivate')
            ->performedOn($this)
            ->useLog($this->getTable())
            ->causedBy(auser())
            ->event('removed')
            ->withProperties([
                'organization_id' => $organization,
                'column' => class_basename( $this),
                'new' => null,
                'old' => $attributes,
            ])
            ->log('deactivate');
    }
}
