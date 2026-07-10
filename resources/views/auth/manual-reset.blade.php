@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#EFE5CB] py-12 px-4">
    <div class="max-w-2xl mx-auto">
        {{-- タイトル --}}
        <h2 class="text-3xl font-bold text-center text-[#4A3C31] mb-8 font-m-plus-rounded">Password reset</h2>

        {{-- フォーム本体（白背景） --}}
        <form id="manualResetForm" method="POST" action="{{ route('password.manual_reset') }}" class="space-y-6 bg-white rounded-xl shadow-md p-8 w-full">
            @csrf

            {{-- メールアドレス --}}
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">メールアドレス</label>
                @error('email')<p class="text-red-500 text-sm mb-1">{{ $message }}</p>@enderror
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-[#4A3C31]">
            </div>

            @if (session('status'))
                <p class="text-sm text-green-700">{{ session('status') }}</p>
            @endif
        </form>

        {{-- フォーム外のボタン --}}
        <div class="text-center pt-6">
            <button type="button"
                onclick="document.getElementById('manualResetForm').submit();"
                class="bg-[#4A3C31] text-white py-2 px-8 rounded-full hover:bg-[#6B573D] transition">
                リセット用メールを送信
            </button>
        </div>
    </div>
</div>
@endsection
