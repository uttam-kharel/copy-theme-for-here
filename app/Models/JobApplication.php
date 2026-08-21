<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'career_id',
        'name',
        'email',
        'phone',
        'resume_path',
        'cover_letter',
        'status',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('created_at');
    }
}
