<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'title',
        'slug',
        'body',
        'image_path',
        'content_value',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'content_value' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
