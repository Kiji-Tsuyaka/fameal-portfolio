<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeletionRequest\StoreDeletionRequest;
use App\Services\DeletionRequest\DeletionRequestService;
use Illuminate\Support\Facades\Auth;

/**
 * ユーザーからの削除依頼を受け付けるControllerです。
 * 所有確認はFormRequest、保存と通知はServiceに分けています。
 */
class DeletionRequestController extends Controller
{
    public function __construct(private DeletionRequestService $deletionRequests)
    {
    }

    public function create()
    {
        $user = Auth::user();
        abort_unless($user, 403);

        return view('mypage.deletion-request', $this->deletionRequests->targetsFor($user));
    }

    public function store(StoreDeletionRequest $request)
    {
        $this->deletionRequests->submit($request->user(), $request->deletionData());

        return redirect()->route('deletion.complete');
    }

    public function complete()
    {
        return view('deletion-request.complete');
    }
}
