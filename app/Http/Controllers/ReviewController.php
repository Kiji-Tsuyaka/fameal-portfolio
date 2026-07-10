<?php

// app/Http/Controllers/ReviewController.php

namespace App\Http\Controllers;

use App\Http\Requests\Review\StoreReviewRequest;
use App\Models\Spot;
use App\Services\Review\ReviewRegistrationService;

/**
 * レビュー投稿の画面遷移を担当するControllerです。
 * 投稿保存と画像処理はReviewRegistrationServiceに任せています。
 */
class ReviewController extends Controller
{
    public function index($spot_id)
    {
        Spot::findOrFail($spot_id);

        return redirect()->route('spot.show', $spot_id);
    }

    // FormRequestで認証・入力検証を済ませ、Serviceには保存に必要な値だけを渡します。
    public function store(StoreReviewRequest $request, ReviewRegistrationService $reviews)
    {
        $review = $reviews->register(
            $request->authenticatedUserId(),
            $request->validated(),
            $request->file('images', [])
        );

        return view('reviews.complete', ['spot' => $review->spot]);
    }

    public function create($spot_id)
    {
        $spot = Spot::findOrFail($spot_id);
        return view('reviews.create', compact('spot'));
    }
}
