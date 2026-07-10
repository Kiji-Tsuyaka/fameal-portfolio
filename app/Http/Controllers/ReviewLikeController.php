<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * レビューのいいね切り替えをAjaxで返すControllerです。
 * pivot操作だけの小さな処理ですが、二重クリック時の例外を避ける実装にしています。
 */
class ReviewLikeController extends Controller
{
    public function toggleLikeAjax(Request $request, Review $review)
    {
        $user = $request->user();
        abort_unless($user, 401);

        $query = DB::table('review_likes')
            ->where('user_id', $user->id)
            ->where('review_id', $review->id);

        // attachではなくinsertOrIgnoreを使い、二重クリック時の一意制約例外を避けます。
        if ($query->exists()) {
            $query->delete();
            $liked = false;
        } else {
            DB::table('review_likes')->insertOrIgnore([
                'user_id' => $user->id,
                'review_id' => $review->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likeCount' => DB::table('review_likes')->where('review_id', $review->id)->count(),
        ]);
    }
}
