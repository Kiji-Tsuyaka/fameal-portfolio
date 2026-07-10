@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">

    <h2 class="text-3xl font-bold text-[#4A3C31] mb-8 text-center font-m-plus-rounded">Complete</h2>

    <div class="bg-white rounded-lg p-8 text-center shadow-md">
        <p class="text-2xl font-semibold mb-4 text-[#4A3C31]">スポットを投稿しました</p>
        <p class="mb-6">
            <a href="{{ route('spot.show', ['id' => $spot->id]) }}" class="text-[#4A3C31] underline">
                投稿したページの確認はこちら
            </a>
        </p>

        {{-- 登録後の確認ページへのリンク --}}
        <a href="{{ route('home') }}" class="block bg-[#4A3C31] text-white font-bold py-2 px-6 rounded-full mx-auto w-48 hover:bg-[#3a2f27] transition">
            Topへ戻る
        </a>
    </div>

</div>
@endsection