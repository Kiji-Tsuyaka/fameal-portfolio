<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SpotImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'spot_id', 'image_path', 'category',
        'thumbnail_path_s', 'thumbnail_path_m', 'is_deleted',
    ];

    public $timestamps = false;

    public function spot()
    {
        return $this->belongsTo(Spot::class);
    }

    // DB行削除と同時に、Storage上の実ファイルも削除して孤児画像を防ぎます。
    protected static function booted(): void
    {
        static::deleting(function (SpotImage $image) {
            foreach ([$image->image_path, $image->thumbnail_path_s, $image->thumbnail_path_m] as $path) {
                static::deletePublicImage($path);
            }
        });
    }

    private static function deletePublicImage(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, 'images/') && !str_contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }
    }
}
