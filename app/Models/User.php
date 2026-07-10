<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'kana',
        'email',
        'tel',
        'zip',
        'address',
        'password',
        'user_type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function hasFavorited($spotId)
    {
        return $this->favorites()->where('spot_id', $spotId)->exists();
    }

    public function spots()
    {
        return $this->hasMany(Spot::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_deleted', 0);
    }

    public function visibleSpots()
    {
        return $this->hasMany(Spot::class)->where('is_deleted', 0);
    }

    // ユーザー削除時は、非表示スポットも含めて関連投稿を削除します。
    protected static function booted()
    {
        static::deleting(function (User $user) {
            // Spotには非表示スコープがあるため、削除時だけ明示的に外します。
            Spot::withoutGlobalScope('not_deleted')
                ->where('user_id', $user->id)
                ->get()
                ->each
                ->delete();

            Review::where('user_id', $user->id)
                ->get()
                ->each
                ->delete();

            $user->favorites()->delete();
        });
    }
}
