<?php

namespace App\Http\Requests\Spot;

use App\Http\Requests\Spot\Concerns\ValidatesSpotInput;
use Illuminate\Foundation\Http\FormRequest;

/**
 * 確認画面からスポットを確定保存するときの検証です。
 * 一時保存済み画像パスを含む、保存直前の値をチェックします。
 */
class StoreSpotRequest extends FormRequest
{
    use ValidatesSpotInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->spotRules(false), [
            'mode' => 'nullable|in:create',
        ]);
    }
}
