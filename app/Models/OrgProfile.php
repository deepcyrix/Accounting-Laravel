<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrgProfile extends Model
{
    use HasFactory;

    protected $connection = 'mysql2';
    protected $fillable = [
        'organization_id', 
        'tin', 
        'website', 
        'email',
        'telephone'
    ];

    public function parent()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}
