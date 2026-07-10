<?php

namespace App\Services\Spot;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * スポット画像の一時保存と本保存を担当します。
 * フォーム確認画面を挟むため、tmp配下に置いた画像を登録確定時にimages配下へ移動します。
 */
class SpotImageService
{
    private const CATEGORY_SLUGS = [
        '外観' => 'gaikan',
        '内観' => 'naikan',
        'メニュー' => 'menu',
        '料理' => 'food',
        'サービス' => 'service',
    ];

    // 投稿確認前の画像は、まだSpotに紐づけず一時領域へ置きます。
    public function storeMainTemporarily(UploadedFile $image): string
    {
        $path = $image->store('tmp', 'public');

        if ($path === false) {
            throw new RuntimeException('メイン画像の一時保存に失敗しました。');
        }

        return $path;
    }

    // カテゴリごとに一時ディレクトリを分け、確認画面でカテゴリ別に扱いやすくします。
    public function storeCategoryTemporarily(UploadedFile $image, string $category): string
    {
        $path = $image->store('tmp/category/' . $this->categorySlug($category), 'public');

        if ($path === false) {
            throw new RuntimeException('カテゴリ画像の一時保存に失敗しました。');
        }

        return $path;
    }

    // hidden値を信頼しすぎないよう、tmp配下かつ実在するファイルだけを本保存へ進めます。
    public function promoteMainImage(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $this->ensureTemporaryPath($path, 'main_image_path');

        $filename = basename($path);
        $from = 'public/' . $path;
        $to = 'public/images/' . $filename;

        if (!Storage::move($from, $to)) {
            throw new RuntimeException('メイン画像の保存に失敗しました。');
        }

        $this->chmodPublicPath('public/images');
        $this->chmodPublicPath($to);

        return 'images/' . $filename;
    }

    public function promoteCategoryImages(array $categoryImages): array
    {
        $promoted = [];

        try {
            foreach ($categoryImages as $category => $paths) {
                $slug = $this->categorySlug($category);
                $dirPath = 'public/images/category/' . $slug;
                Storage::makeDirectory($dirPath);
                $this->chmodPublicPath($dirPath);

                foreach ((array) $paths as $tmpPath) {
                    $this->ensureTemporaryPath($tmpPath, 'category_images_path');

                    $filename = basename($tmpPath);
                    $from = 'public/' . $tmpPath;
                    $to = $dirPath . '/' . $filename;

                    if (!Storage::move($from, $to)) {
                        throw new RuntimeException('カテゴリ画像の保存に失敗しました。');
                    }

                    $this->chmodPublicPath($to);

                    $promoted[] = [
                        'image_path' => 'images/category/' . $slug . '/' . $filename,
                        'category' => $category,
                    ];
                }
            }
        } catch (Throwable $exception) {
            // 複数画像の途中で失敗した場合、先に移動済みの画像を戻せないため削除します。
            $this->deletePromotedImages(array_column($promoted, 'image_path'));

            throw $exception;
        }

        return $promoted;
    }

    // 削除対象はアプリが生成したimages配下に限定し、任意パス削除を防ぎます。
    public function deletePromotedImages(array $paths): void
    {
        $safePaths = array_values(array_unique(array_filter($paths, function ($path) {
            return is_string($path) && str_starts_with($path, 'images/') && !str_contains($path, '..');
        })));

        foreach ($safePaths as $path) {
            Storage::delete('public/' . $path);
        }
    }

    // 日本語カテゴリ名をURL/パスで扱いやすい固定スラッグへ変換します。
    private function categorySlug(string $category): string
    {
        return self::CATEGORY_SLUGS[$category] ?? 'uncategorized';
    }

    // hiddenで渡されたパスが改ざんされていないか、本保存前に必ず確認します。
    private function ensureTemporaryPath(string $path, string $attribute): void
    {
        if (!str_starts_with($path, 'tmp/') || str_contains($path, '..') || !Storage::exists('public/' . $path)) {
            throw ValidationException::withMessages([
                $attribute => 'アップロード画像の指定が正しくありません',
            ]);
        }
    }

    // ローカル/Docker環境で画像がブラウザ表示できるよう、保存後に権限を整えます。
    private function chmodPublicPath(string $path): void
    {
        $fullPath = storage_path('app/' . $path);

        if (file_exists($fullPath)) {
            chmod($fullPath, 0755);
        }
    }
}
