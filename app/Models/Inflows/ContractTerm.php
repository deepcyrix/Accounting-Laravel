<?php

namespace App\Models\Inflows;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractTerm extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'description', 'demands', 'amount', 'percentage'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
