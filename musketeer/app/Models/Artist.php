<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artist extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'username',
        'bio',
        'profile_image_url',
        'followers_count',
        'is_featured',
        'featured_start_date',
        'website_url',
        'social_links',
        'genres',
    ];

    protected function casts()
    {
        return [
            'is_featured' => 'boolean',
            'featured_start_date' => 'timestamp',
            'social_links' => 'array',
        ];
    }
}
