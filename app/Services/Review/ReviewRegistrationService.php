<?php

namespace App\Services\Review;

use App\Models\Review;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * レビュー投稿の保存処理を担当します。
 * DB登録と画像保存をまとめ、途中失敗時にレビューだけ・画像だけが残らないようにしています。
 */
class ReviewRegistrationService
{
    /**
     * @param array<int, UploadedFile> $images
     */
    public function register(int $userId, array $data, array $images = []): Review
    {
        $storedPaths = [];

        try {
            // 画像ファイルはDBトランザクションでは戻らないため、保存済みパスを記録しておきます。
            return DB::transaction(function () use ($userId, $data, $images, &$storedPaths) {
                $review = Review::create([
                    'user_id' => $userId,
                    'spot_id' => $data['spot_id'],
                    'rating' => $data['rating'],
                    'comment' => $data['comment'],
                ]);

                foreach ($images as $image) {
                    $path = $this->storeImage($image, $review->id);
                    $storedPaths[] = $path;

                    $review->images()->create([
                        'image_path' => $path,
                    ]);
                }

                return $review->load(['spot', 'images']);
            });
        } catch (Throwable $exception) {
            // DB登録や画像DB登録で失敗した場合、先に保存した画像ファイルを削除します。
            if ($storedPaths !== []) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $exception;
        }
    }

    // レビューIDごとにディレクトリを分け、後からレビュー単位で画像を掃除しやすくします。
    private function storeImage(UploadedFile $image, int $reviewId): string
    {
        $path = $image->store('reviews/' . $reviewId, 'public');

        if ($path === false) {
            throw new RuntimeException('レビュー画像の保存に失敗しました。');
        }

        return $path;
    }
}
