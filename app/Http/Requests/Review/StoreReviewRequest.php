<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * レビュー投稿の認証と入力検証を担当します。
 * 画像枚数・サイズ・形式をここで絞り、保存サービスに安全な値だけを渡します。
 */
class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() || Auth::guard('admin')->check();
    }

    public function rules(): array
    {
        return [
            'spot_id' => 'required|exists:spots,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'images' => 'nullable|array|max:3',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function authenticatedUserId(): int
    {
        return (int) (Auth::id() ?? Auth::guard('admin')->id());
    }
}
