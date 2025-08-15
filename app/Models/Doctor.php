<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    // Tambahkan 'slug' ke dalam $fillable
    protected $fillable = ['specialty_id', 'name', 'slug', 'photo', 'description', 'schedule', 'is_active'];

    protected $casts = [
        'schedule' => 'array',
    ];
    
    // Fungsi ini akan berjalan otomatis saat model dibuat atau disimpan
    protected static function booted(): void
    {
        static::creating(function (Doctor $doctor) {
            $doctor->slug = self::createUniqueSlug($doctor->name);
        });

        static::updating(function (Doctor $doctor) {
            if ($doctor->isDirty('name')) {
                $doctor->slug = self::createUniqueSlug($doctor->name, $doctor->id);
            }
        });
    }

    // Fungsi helper untuk membuat slug unik
    private static function createUniqueSlug($name, $excludeId = null)
    {
        $slug = Str::slug($name);
        $count = 1;
        $originalSlug = $slug;
        
        $query = self::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
            $query = self::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        return $slug;
    }

    // public function getRouteKeyName(): string
    // {
    //     return 'slug';
    // }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }
}
