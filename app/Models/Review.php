<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'spot_id',
        'rating',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function spot()
    {
        return $this->belongsTo(Spot::class);
    }

    public function images()
    {
        return $this->hasMany(ReviewImage::class);
    }

    public function deletionRequests()
    {
        return $this->hasMany(DeletionRequest::class);
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'review_likes');
    }

    // レビュー削除時は画像・いいね・削除依頼も一緒に片付けます。
    protected static function booted(): void
    {
        static::deleting(function (Review $review) {
            $review->deletionRequests()->delete();
            $review->likedByUsers()->detach();
            $review->images()->get()->each->delete();
        });
    }
}
