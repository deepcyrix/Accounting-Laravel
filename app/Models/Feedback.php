<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Feedback extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';

    protected $table = 'feedbacks';

    protected $fillable = [
        'rating',
        'reason',
        'user_id',
        'organization_id',
        'platform_id',
    ];

    const CRAZY = 1;

    const HAPPY = 2;

    const EMPTY = 3;

    const SAD = 4;

    const ANGRY = 5;

    protected function rating()
    {
        return Attribute::make(
            get: fn ($value) => $this->getRatingNameByValue($value)
        );
    }

    public function getRatingNameAttribute()
    {
        return Str::title($this->getRatingNameByValue($this->rating));
    }

    protected function getRatingNameByValue($value)
    {
        return array_flip((new \ReflectionClass(self::class))->getConstants())[$value];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
