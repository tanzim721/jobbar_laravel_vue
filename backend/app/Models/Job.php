<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'description',
        'company_name',
        'location',
        'salary',
        'type',
        'deadline'
    ];

    protected $casts = [
        'salary' => 'decimal:2',
        'deadline' => 'date',
    ];
}
