<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoadmapItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'step_number',
        'year_period',
        'title',
        'description',
        'order',
        'is_completed',
        'is_active',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];
}
