<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Spot extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'address', 'latitude', 'longitude',
        'city', 'tel', 'access', 'parking', 'website', 'instagram', 'open_hours', 'holidays',
        'facilities', 'available_times', 'payment_methods', 'menu_items', 'genre_id',
        'is_deleted', 'main_image_path',
    ];

    protected $casts = [
        'facilities' => 'array',
        'available_times' => 'array',
        'payment_methods' => 'array',
        'menu_items' => 'array',
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function images()
    {
        return $this->hasMany(SpotImage::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'spot_tag');
    }

    // 通常表示では非表示レビューを除外します。削除処理ではallReviews()を使います。
    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_deleted', 0);
    }

    // 削除時など、非表示レビューも含めて処理したい場面で使います。
    public function allReviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function menuItems()
    {
        return $this->hasMany(SpotMenuItem::class);
    }

    public function deletionRequests()
    {
        return $this->hasMany(DeletionRequest::class);
    }

    // 通常画面では非表示スポットを返さないよう、モデル全体にスコープをかけています。
    protected static function booted()
    {
        static::addGlobalScope('not_deleted', function (Builder $builder) {
            $builder->where('is_deleted', 0);
        });

        static::deleting(function (Spot $spot) {
            // DBのcascadeだけに任せると画像削除イベントが走らないため、関連モデルを明示的に削除します。
            $spot->allReviews()->get()->each->delete();
            $spot->images()->get()->each->delete();
            $spot->favorites()->delete();
            $spot->menuItems()->delete();
            $spot->tags()->detach();
            $spot->deletionRequests()->delete();
            static::deletePublicImage($spot->main_image_path);
        });
    }

    // ユーザー入力ではなくアプリが生成したimages配下だけを削除対象にします。
    private static function deletePublicImage(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, 'images/') && !str_contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }
    }
}
