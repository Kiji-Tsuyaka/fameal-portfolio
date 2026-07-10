@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#EFE5CB] py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-[#4A3C31] mb-8 font-m-plus-rounded">Password reset</h2>

        <div class="space-y-6 bg-white rounded-xl shadow-md p-8 w-full text-center">
            <p class="text-2xl font-semibold text-[#4A3C31]">リセット用メールを送信しました</p>
            <p class="text-sm leading-7 text-[#756758]">
                入力されたメールアドレス宛に、パスワード再設定用のリンクを送信しました。<br>
                ローカル環境では Mailpit でメール内容を確認できます。
            </p>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:justify-center">
                <a href="{{ route('login') }}" class="inline-flex justify-center rounded-full bg-[#4A3C31] px-8 py-2 text-sm font-bold text-white hover:bg-[#6B573D] transition">
                    Loginへ戻る
                </a>
                <a href="http://localhost:8025" target="_blank" rel="noopener noreferrer" class="inline-flex justify-center rounded-full border border-[#4A3C31]/20 bg-white px-8 py-2 text-sm font-bold text-[#4A3C31] hover:border-[#a36f45] hover:text-[#a36f45] transition">
                    Mailpitを開く
                </a>
            </div>
        </div>
    </div>
</div>
@endsection