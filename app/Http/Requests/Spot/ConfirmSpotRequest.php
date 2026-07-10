<?php

namespace App\Http\Requests\Spot;

use App\Http\Requests\Spot\Concerns\ValidatesSpotInput;
use Illuminate\Foundation\Http\FormRequest;

/**
 * スポット投稿の確認画面へ進む前の検証です。
 * 新規投稿と編集で画像必須条件が違うため、modeを見てルールを切り替えています。
 */
class ConfirmSpotRequest extends FormRequest
{
    use ValidatesSpotInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isEdit = $this->input('mode') === 'edit';

        return array_merge($this->spotRules($isEdit, true), [
            'id' => $isEdit ? 'required|integer|exists:spots,id' : 'nullable',
            'mode' => 'nullable|in:create,edit',
            'main_image_path' => 'nullable|string|max:255',
            'main_image' => [
                $isEdit ? 'nullable' : 'required_without:main_image_path',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
    }
}
