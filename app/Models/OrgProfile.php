<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrgProfile extends Model
{
    use HasFactory;
    use OrganizationTrait;

    protected $connection = 'mysql2';

    protected $fillable = [
        'organization_id',
        'tin',
        'website',
        'email',
        'telephone',
    ];

    protected $observables = ['updateColumns'];

    public function parent()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

     /**Start Custom Events here */
    public function updateColumns()
    {
        $this->fireModelEvent('updateColumns');
    }
     /**End Custom Events here */
}
