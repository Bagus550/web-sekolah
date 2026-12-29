<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'file_path',
        'file_size',
        'category',
        'download_count',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
