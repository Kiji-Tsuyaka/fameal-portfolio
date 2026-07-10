@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#fbf5ec] px-4 py-16">
    <div class="mx-auto max-w-2xl rounded-xl bg-white p-8 text-center shadow-md">
        <div class="mx-auto mb-6 grid h-16 w-16 place-items-center rounded-full bg-[#F7EBD6] text-[#4A3C31]">
            <i class="fas fa-envelope-open-text text-2xl"></i>
        </div>

        <p class="mb-3 text-sm font-black uppercase tracking-[0.22em] text-[#a36f45]">Deletion request sent</p>
        <h2 class="mb-4 text-3xl font-black text-[#3f342b] font-m-plus-rounded">削除依頼を送信しました</h2>
        <p class="mx-auto max-w-lg text-sm leading-7 text-[#756758]">
            ご依頼内容を受け付けました。管理者が内容を確認し、必要に応じて対応します。
            ローカル環境では通知メールを Mailpit で確認できます。
        </p>

        @if (app()->environment('local'))
            <a href="http://localhost:8025" target="_blank" rel="noopener noreferrer"
               class="mt-6 inline-flex items-center gap-2 rounded-full border border-[#4A3C31]/20 bg-white px-5 py-2.5 text-sm font-bold text-[#4A3C31] transition hover:border-[#a36f45] hover:text-[#a36f45]">
                Mailpitを開く <i class="fas fa-arrow-up-right-from-square text-xs"></i>
            </a>
        @endif

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('mypage') }}" class="rounded-full bg-[#4A3C31] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#6B573D]">
                マイページへ戻る
            </a>
            <a href="{{ route('home') }}" class="rounded-full bg-[#F7EBD6] px-6 py-3 text-sm font-bold text-[#4A3C31] transition hover:bg-[#eadfc8]">
                トップへ戻る
            </a>
        </div>
    </div>
</div>
@endsection