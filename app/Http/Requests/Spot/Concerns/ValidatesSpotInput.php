<?php

namespace App\Http\Requests\Spot\Concerns;

use App\Support\TagCategory;
use Illuminate\Validation\Rule;

/**
 * スポット投稿・確認・編集で共通利用する入力ルールです。
 * 同じ項目を複数のRequestで検証するため、ルールの重複をここに集約しています。
 */
trait ValidatesSpotInput
{
    protected function spotRules(bool $isEdit = false, bool $allowCustomGenre = false): array
    {
        // 確認画面では新規ジャンル名も受け付け、保存時には既存ジャンルIDに正規化します。
        $genreRule = $allowCustomGenre
            ? 'required|string'
            : 'required|exists:genres,id';

        return [
            'name' => 'required|string|max:50',
            'category' => ['nullable', 'string', 'max:50', Rule::in(TagCategory::all())],
            'address' => 'required|string|max:255',
            'tel' => 'nullable|string|max:20',
            'access' => 'nullable|string|max:255',
            'open_hours' => 'nullable|string|max:100',
            'holidays' => 'nullable|string|max:100',
            'parking' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'genre_id' => $genreRule,
            'menu_items' => 'nullable|array',
            'menu_items.*' => 'nullable|string|max:100',
            'payment_methods' => 'nullable|array',
            'payment_methods.*' => 'nullable|string|max:50',
            'tags' => 'nullable|array',
            'tags.*' => 'nullable|string|max:50',
            // 自由追加タグもカテゴリ付きで送ることで、未分類タグの乱立を防ぎます。
            'tag_categories' => 'nullable|array',
            'tag_categories.*' => ['nullable', 'string', 'max:50', Rule::in(TagCategory::all())],
            'main_image_path' => $isEdit ? 'nullable|string|max:255' : 'required|string|max:255',
            'category_images_path' => 'nullable|array',
            'category_images_path.*' => 'nullable|array',
            'category_images_path.*.*' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'available_times' => 'nullable|array',
            'available_times.*' => 'nullable|string|in:モーニング,ランチ,ディナー',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '店舗名は必須です',
            'address.required' => '住所は必須です',
            'genre_id.required' => 'ジャンルは必須です',
            'genre_id.exists' => '選択されたジャンルが存在しません',
            'main_image_path.required' => 'メイン画像は必須です',
            'website.url' => 'ウェブサイトはURL形式で入力してください',
            'instagram.url' => 'InstagramはURL形式で入力してください',
            'latitude.between' => '緯度の値が正しくありません',
            'longitude.between' => '経度の値が正しくありません',
        ];
    }
}
