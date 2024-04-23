<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationInvitation extends Model
{
    use HasFactory;
    use OrganizationTrait;

    protected $connection = 'mysql2';
    protected $fillable = [
        'email', 'token', 'roles',
    ];
}
