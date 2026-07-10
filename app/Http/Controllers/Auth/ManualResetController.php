<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Throwable;

class ManualResetController extends Controller
{
    public function show()
    {
        abort_unless(config('features.password_reset'), 404);

        return view('auth.manual-reset');
    }

    public function reset(Request $request)
    {
        abort_unless(config('features.password_reset'), 404);

        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ], [
            'email.required' => 'メールアドレスは必須です',
            'email.email' => '有効なメールアドレスを入力してください（例: user@example.com）',
        ]);

        try {
            $status = Password::sendResetLink($validated);
        } catch (TransportExceptionInterface|Throwable $exception) {
            Log::warning('Password reset mail could not be sent.', [
                'email' => $validated['email'],
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'メール送信に失敗しました。時間をおいて再度お試しください。']);
        }

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()->route('password.manual_reset.sent');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }

    public function sent()
    {
        abort_unless(config('features.password_reset'), 404);

        return view('auth.manual-reset-sent');
    }
}