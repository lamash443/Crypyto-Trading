<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'links',
        'order',
        'is_active',
    ];

    protected $casts = [
        'links' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];
}
