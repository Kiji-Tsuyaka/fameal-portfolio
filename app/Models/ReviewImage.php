<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ReviewImage extends Model
{
    protected $fillable = [
        'review_id',
        'image_path',
    ];

    public function review()
    {
        return $this->belongsTo(Review::class);
    }

    // レビュー画像DB行を削除するとき、Storage上の投稿画像も一緒に削除します。
    protected static function booted(): void
    {
        static::deleting(function (ReviewImage $image) {
            if ($image->image_path && str_starts_with($image->image_path, 'reviews/')) {
                Storage::disk('public')->delete($image->image_path);
            }
        });
    }
}
