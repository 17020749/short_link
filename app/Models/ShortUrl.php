<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShortUrl extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'original_url',
        'title',
        'clicks',
        'expires_at',
    ];

    protected $casts = [
        'clicks' => 'integer',
        'expires_at' => 'datetime',
    ];
}
