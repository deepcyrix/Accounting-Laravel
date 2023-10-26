<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectContract extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'project_id',
        'amount',
        'contract_date',
        'ammended_date',
        'start_date',
        'completion_date',
        'tax_type',
        'sig_client',
        'sig_contractors',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function files()
    {
        return $this->hasMany(ContractFile::class);
    }
}
