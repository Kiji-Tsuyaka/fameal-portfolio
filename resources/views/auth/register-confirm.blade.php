@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-[#4A3C31] mb-8">Confirm</h2>

        <div class="bg-white rounded-xl shadow-md p-8 space-y-6">
            {{-- 各項目の表示 --}}
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">名前</label>
                <p>{{ $input['name'] }}</p>
            </div>
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">名前（フリガナ）</label>
                <p>{{ $input['kana'] }}</p>
            </div>
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">メールアドレス</label>
                <p>{{ $input['email'] }}</p>
            </div>
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">電話番号</label>
                <p>{{ $input['tel'] }}</p>
            </div>
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">郵便番号</label>
                <p>{{ $input['zip'] }}</p>
            </div>
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">住所</label>
                <p>{{ $input['address'] }}</p>
            </div>
            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">パスワード</label>
                <p>{{ str_repeat('●', strlen($input['password'])) }}</p>
            </div>
        </div>

        {{-- 戻る・送信ボタン --}}
        <div class="text-center flex justify-center gap-8 mt-10">
            <form id="backForm" method="POST" action="{{ route('register') }}">
                @csrf
                @foreach ($input as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <button type="submit" class="bg-white text-[#4A3C31] px-10 py-3 rounded-full text-base border">
                    Back
                </button>
            </form>

            <form method="POST" action="{{ route('register.complete') }}">
                @csrf
                @foreach ($input as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <button type="submit" class="bg-[#4A3C31] text-white px-10 py-3 rounded-full text-base">
                    Sign Up
                </button>
            </form>
        </div>
    </div>
</div>
@endsection