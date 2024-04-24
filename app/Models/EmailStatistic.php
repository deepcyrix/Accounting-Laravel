<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailStatistic extends Model
{
    use HasFactory;

    protected $table = 'email_statistics';

    protected $fillable = [
        'month',
        'year',
        'total_emails',
        'successful_emails',
        'failed_emails',
    ];
}
