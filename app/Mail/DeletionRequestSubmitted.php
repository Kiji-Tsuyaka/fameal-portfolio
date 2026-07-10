<?php

namespace App\Mail;

use App\Models\DeletionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeletionRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public DeletionRequest $deletionRequest)
    {
        $this->deletionRequest->loadMissing(['user', 'spot', 'review.spot']);
    }

    public function build(): self
    {
        return $this->subject('【Fameal】削除依頼が届きました')
            ->text('emails.deletion-request-submitted')
            ->with([
                'targetLabel' => $this->targetLabel(),
            ]);
    }

    public function targetLabel(): string
    {
        if ($this->deletionRequest->spot) {
            return 'スポット: ' . $this->deletionRequest->spot->name;
        }

        return 'レビュー: ' . ($this->deletionRequest->review?->spot?->name ?? '対象スポット不明');
    }
}