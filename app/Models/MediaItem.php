<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MediaItem extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'path', 'disk', 'mime_type', 'size'];

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }
}
