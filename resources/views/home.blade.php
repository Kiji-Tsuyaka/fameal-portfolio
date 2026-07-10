@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">

    <h2 class="text-xl font-bold mb-4">共通コンポーネント確認</h2>

    {{-- ボタン --}}
    <x-button class="bg-blue-500 text-white px-4 py-2 rounded">保存する</x-button>

    {{-- 入力フォーム --}}
    <x-input label="店舗名" name="name" type="text" />

    {{-- 店舗カード (仮データ) --}}
    @php
        $dummyShop = (object)[
            'name' => 'サンプルカフェ',
            'address' => '東京都渋谷区1-2-3',
            'category' => 'カフェ'
        ];
    @endphp

    <x-spot-card :shop="$dummyShop" />

</div>
@endsection
