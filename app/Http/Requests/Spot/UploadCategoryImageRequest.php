<?php

namespace App\Http\Requests\Spot;

use Illuminate\Foundation\Http\FormRequest;

/**
 * カテゴリ画像の一時アップロード検証です。
 * 想定外カテゴリ名で保存先ディレクトリが増えないよう、カテゴリを固定値に制限しています。
 */
class UploadCategoryImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'required|string|in:外観,内観,メニュー,料理,サービス',
        ];
    }
}
