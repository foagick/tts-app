<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = [
        'original_text',
        'translated_text',
        'source_lang',
        'target_lang',
        'voice',
        'pitch',
        'speed',
        'audio_path',
        'audio_duration',
        'size_bytes',
        'status',
        'error_message',
    ];

    protected $casts = [
        'pitch' => 'float',
        'speed' => 'float',
        'audio_duration' => 'integer',
        'size_bytes' => 'integer',
    ];
}
