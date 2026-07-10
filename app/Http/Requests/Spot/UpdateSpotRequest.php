<?php

namespace App\Http\Requests\Spot;

use App\Http\Requests\Spot\Concerns\ValidatesSpotInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * スポット編集保存時の検証です。
 * このアプリでは要件として、ログイン済みユーザーまたは管理者なら編集可能にしています。
 */
class UpdateSpotRequest extends FormRequest
{
    use ValidatesSpotInput;

    public function authorize(): bool
    {
        return Auth::check() || Auth::guard('admin')->check();
    }

    public function rules(): array
    {
        return array_merge($this->spotRules(true), [
            'id' => 'nullable|integer|exists:spots,id',
            'mode' => 'nullable|in:edit',
        ]);
    }
}
