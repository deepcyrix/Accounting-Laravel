<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPosition extends Model
{
    use HasFactory;
    use OrganizationTrait;

    protected $connection = 'mysql';

    protected $fillable = [
        'user_id', 'organization_id', 'position',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUserWide($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
