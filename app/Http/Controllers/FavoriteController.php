<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Spot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * スポットのお気に入り切り替えをAjaxで返すControllerです。
 * 画面側が即時に件数更新できるよう、最新の件数もJSONで返します。
 */
class FavoriteController extends Controller
{
    public function toggleAjax(Request $request, $spotId)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => '未ログインです'], 401);
        }

        Spot::findOrFail($spotId);

        $deleted = Favorite::where('user_id', $user->id)
            ->where('spot_id', $spotId)
            ->delete();

        // insertOrIgnoreを使い、短時間の二重送信でunique制約例外が出にくい実装にしています。
        if ($deleted > 0) {
            $favorited = false;
        } else {
            Favorite::insertOrIgnore([
                'user_id' => $user->id,
                'spot_id' => $spotId,
                'created_at' => now(),
            ]);
            $favorited = true;
        }

        $favoritesCount = Favorite::where('spot_id', $spotId)->count();

        return response()->json([
            'favorited' => $favorited,
            'favoritesCount' => $favoritesCount,
        ]);
    }
}
