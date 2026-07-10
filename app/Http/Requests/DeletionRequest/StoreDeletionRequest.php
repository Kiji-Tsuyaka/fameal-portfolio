<?php

namespace App\Http\Requests\DeletionRequest;

use App\Models\Review;
use App\Models\Spot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

/**
 * 削除依頼フォームの入力検証と所有確認を担当します。
 * Controllerに所有確認ロジックを置かず、リクエスト単位で不正な対象IDを弾きます。
 */
class StoreDeletionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:spot,review',
            'target_id' => 'required|integer',
            'reason' => 'required|string|max:1000',
        ];
    }

    // typeとtarget_idの組み合わせがログインユーザー本人の投稿か、通常のrules後に確認します。
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if (!$this->ownedTargetExists()) {
                    $validator->errors()->add('target_id', '選択された投稿が見つかりません。');
                }
            },
        ];
    }

    public function deletionData(): array
    {
        $validated = $this->validated();

        return [
            'type' => $validated['type'],
            'target_id' => (int) $validated['target_id'],
            'reason' => $validated['reason'],
        ];
    }

    private function ownedTargetExists(): bool
    {
        $userId = Auth::id();

        if ($this->input('type') === 'spot') {
            return Spot::where('user_id', $userId)->whereKey($this->input('target_id'))->exists();
        }

        return Review::where('user_id', $userId)->whereKey($this->input('target_id'))->exists();
    }
}
