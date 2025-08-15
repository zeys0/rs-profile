<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Hero extends Model
{
    use HasFactory, SoftDeletes;
    // app/Models/Hero.php
protected $fillable = [
    'image',
    'title',
    'subtitle',
    'is_active',
];
}
