<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceEmailSetting extends Model
{
    use HasFactory;
    protected $connection = 'mysql';

    protected $fillable = [
        'organization_id',
        'instruction',
        'sender_email',
        'sender_name',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}
