<?php

namespace App\Http\Requests\Spot;

use Illuminate\Foundation\Http\FormRequest;

/**
 * メイン画像の一時アップロード検証です。
 * 確認画面を挟むため、まずtmp配下へ保存する前提で画像だけを受け付けます。
 */
class UploadTempImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
