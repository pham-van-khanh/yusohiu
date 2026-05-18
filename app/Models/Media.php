<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'disk', 'type', 'mime_type', 'filename', 'original_name', 'path', 'url', 'alt', 'caption',
        'width', 'height', 'duration', 'size', 'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];
}
