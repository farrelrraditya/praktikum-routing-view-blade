<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Technology extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($technology) {
            if (empty($technology->slug)) {
                $technology->slug = Str::slug($technology->name);
            }
        });

        static::saved(fn () => Cache::forget('portfolio.technologies'));
        static::deleted(fn () => Cache::forget('portfolio.technologies'));
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }
}
