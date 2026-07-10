<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'category', 'sort_order'];

    public function spots()
    {
        return $this->belongsToMany(Spot::class, 'spot_tag');
    }

    protected static function booted()
    {
        static::creating(function ($tag) {
            if (empty($tag->slug)) {
                $tag->slug = rawurlencode(Str::slug($tag->name, '-') . '-' . Str::random(5));
            }
        });
    }
}
