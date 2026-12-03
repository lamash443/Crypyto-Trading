<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'page',
        'section',
        'title',
        'subtitle',
        'content',
        'image',
        'button_text',
        'button_link',
        'order',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata' => 'array',
        'order' => 'integer',
    ];

    public static function getSection(string $section, string $page = 'home'): ?static
    {
        return static::where('page', $page)
            ->where('section', $section)
            ->where('is_active', true)
            ->first();
    }
}
