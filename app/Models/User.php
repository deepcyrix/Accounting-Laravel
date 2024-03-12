<?php

namespace App\Models;

use App\Concerns\SpecifiesTableOnOtherConnection;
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
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use HasRoles;
    use LogsActivity;
    use Notifiable;
    use PasswordHistoryTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use TwoFactorAuthenticatable;
    use SpecifiesTableOnOtherConnection;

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

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->setDescriptionForEvent(fn (string $eventName) => "This user has been {$eventName} by " . $this->full_name)
        ->useLogName('users')
        ->logOnly(['first_name', 'middle_name', 'last_name', 'suffix', 'email', 'phone', 'telephone', 'bio', 'last_login_at', 'email_verified_at', 'password_changed_at'])
        ->dontLogIfAttributesChangedOnly(['password', 'remember_token'])
        ->logOnlyDirty();
    }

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
        return $this->hasRole('Client') && $this->hasVerifiedEmail();
    }

    public function getFullNameLong()
    {
        return $this->middle_name ? $this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name : $this->getFullNameShort();
    }

    public function getFullNameShort()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getActiveOrgIdAttribute()
    {
        return $this->setting()->organization->id;
    }

    public function getActiveOrganizationNameAttribute()
    {
        return $this->organization->name;
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('active_organization_id', $this->active_organization_id);
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'active_organization_id', 'id');
    }

    public function isAdministrator()
    {
        return $this->hasRole('Administrator');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class)->withPivot('role');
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

    public function team()
    {
        return $this->hasMany(Team::class);
    }

    public function tmember()
    {
        return $this->hasOne(TeamMember::class);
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

        return $first . '' . $last;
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

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
}
