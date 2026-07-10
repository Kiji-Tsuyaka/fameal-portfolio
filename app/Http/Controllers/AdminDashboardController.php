<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Spot;
use App\Models\Review;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $generalUsers = User::with(['visibleSpots.reviews.user', 'visibleSpots.reviews.images'])
            ->where('user_type', 'general')
            ->where('is_deleted', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', [
            'users' => $generalUsers,
        ]);
    }

    public function hide(User $user)
    {
        $user->is_deleted = 1;
        $user->save();
        return back()->with('success', 'ユーザーを非表示にしました。');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'ユーザーを削除しました。');
    }

    public function destroyReview(Review $review)
    {
        $review->deletionRequests()->delete();

        $review->delete();

        return back()->with('success', 'レビューを削除しました。');
    }

    public function hideSpot(Spot $spot)
    {
        $spot->is_deleted = 1;
        $spot->save();
        return back()->with('success', 'スポットを非表示にしました。');
    }

    public function destroySpot(Spot $spot)
    {
        $spot->delete();
        return back()->with('success', 'スポットを削除しました。');
    }
}