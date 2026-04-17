<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnouncementDismissal extends Model
{
    protected $table = 'announcement_dismissals';
    protected $connection = 'mysql2';
    
    protected $fillable = [
        'user_id',
        'announcement_id',
    ];
    
    public $timestamps = true;
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }
}