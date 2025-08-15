<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
   protected $fillable = [
    'title',
    'youtube_url',
    'embed_url',
    'is_active',
    ];
}
