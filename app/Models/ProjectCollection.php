<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectCollection extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'collection_date', 'remarks'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
