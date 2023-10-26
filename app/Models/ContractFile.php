<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractFile extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'is_active', 'type', 'remarks'];

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function contract()
    {
        return $this->belongsTo(ProjectContract::class);
    }
}
