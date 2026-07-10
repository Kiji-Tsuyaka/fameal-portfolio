<?php

namespace App\Services\DeletionRequest;

use App\Mail\DeletionRequestSubmitted;
use App\Models\DeletionRequest;
use App\Models\Review;
use App\Models\Spot;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * 削除依頼の保存と管理者通知を担当します。
 * メール送信に失敗しても依頼自体は残し、運用上追えるようログに記録します。
 */
class DeletionRequestService
{
    public function targetsFor(User $user): array
    {
        return [
            'spots' => Spot::where('user_id', $user->id)->get(),
            'reviews' => Review::with('spot')->where('user_id', $user->id)->get(),
        ];
    }

    public function submit(User $user, array $data): DeletionRequest
    {
        $deletion = DeletionRequest::create([
            'user_id' => $user->id,
            'spot_id' => $data['type'] === 'spot' ? $data['target_id'] : null,
            'review_id' => $data['type'] === 'review' ? $data['target_id'] : null,
            'reason' => $data['reason'],
        ]);

        $this->notify($deletion);

        return $deletion;
    }

    // 本番はSMTP、ローカルはMailpitを想定し、送信失敗時はユーザー操作を止めずログに残します。
    private function notify(DeletionRequest $deletion): void
    {
        $to = config('mail.deletion_request_to');

        if (blank($to)) {
            return;
        }

        try {
            Mail::to($to)->send(new DeletionRequestSubmitted($deletion));
        } catch (Throwable $exception) {
            Log::warning('Failed to send deletion request notification.', [
                'deletion_request_id' => $deletion->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
