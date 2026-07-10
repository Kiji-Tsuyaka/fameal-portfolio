<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(Request $request): View
    {
        if ($request->isMethod('post')) {
            $request->flash();
        }

        return view('auth.register');
    }

    public function confirm(Request $request): View
    {
        $validated = $request->validate($this->registrationRules(), $this->validationMessages());

        return view('auth.register-confirm', ['input' => $validated]);
    }

    public function complete(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->registrationRules(), $this->validationMessages());

        $user = User::create([
            'name' => $validated['name'],
            'kana' => $validated['kana'],
            'email' => $validated['email'],
            'tel' => $validated['tel'],
            'zip' => $validated['zip'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
            'user_type' => 'general',
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('register.complete.view');
    }

    public function completeView(): View
    {
        return view('auth.register-complete');
    }

    private function registrationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'kana' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'regex:/^[^@]+@[^@]+\.[^@]+$/', 'max:255', 'unique:' . User::class],
            'tel' => ['required', 'regex:/^[0-9]+$/', 'max:11'],
            'zip' => ['required', 'regex:/^[0-9]{7}$/'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'password_confirmation' => ['required', 'string'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name.required' => '名前は必須です',
            'kana.required' => 'フリガナは必須です',
            'email.required' => 'メールアドレスは必須です',
            'email.regex' => '有効なメールアドレスを入力してください（例: user@example.com）',
            'email.unique' => 'このメールアドレスはすでに登録されています',
            'tel.required' => '電話番号は必須です',
            'tel.regex' => '電話番号はハイフンなしの半角数字で入力してください',
            'tel.max' => '電話番号は最大11桁です',
            'zip.required' => '郵便番号は必須です',
            'zip.regex' => '郵便番号はハイフンなしの半角7桁で入力してください',
            'address.required' => '住所は必須です',
            'password.required' => 'パスワードは必須です',
            'password.confirmed' => 'パスワードが一致しません',
            'password_confirmation.required' => 'パスワード確認は必須です',
        ];
    }
}