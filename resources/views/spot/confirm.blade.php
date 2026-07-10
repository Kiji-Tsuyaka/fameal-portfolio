@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">

    <h2 class="text-3xl font-bold text-[#4A3C31] mb-8 text-center font-m-plus-rounded">
        {{ $mode === 'edit' ? 'Confirm' : 'Confirm' }}
    </h2>

    {{-- ▼ 戻る用フォーム（form外に定義してJSでsubmit） --}}
    <form id="backForm" method="POST" action="{{ route('spot.back') }}" style="display: none;">
        @csrf
        <input type="hidden" name="back_data" value="{{ json_encode($input) }}">
        <input type="hidden" name="mode" value="{{ $mode }}">
    </form>

    {{-- ▼ 登録用フォーム --}}
    <form method="POST" action="{{ $mode === 'edit' ? route('spot.update', $input['id']) : route('spot.store') }}">
        @csrf

        @if ($mode === 'edit' && isset($input['id']))
            @method('PUT')
            <input type="hidden" name="id" value="{{ $input['id'] }}">
        @endif

        {{-- 店舗情報 --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-2xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Shop information</h3>

            @foreach ([
                'name' => '店舗名', 'address' => '住所', 'tel' => '電話番号', 'access' => 'アクセス',
                'open_hours' => '営業時間', 'holidays' => '定休日', 'parking' => '駐車場',
                'website' => 'ウェブサイト', 'instagram' => 'Instagram'
            ] as $field => $label)
                <div class="mb-4">
                    <strong>{{ $label }}</strong><br> {{ $input[$field] ?? '未入力' }}
                    <input type="hidden" name="{{ $field }}" value="{{ $input[$field] ?? '' }}">
                </div>
            @endforeach

            <div class="mb-4">
                <strong>営業時間帯</strong><br>
                @if (!empty($input['available_times']))
                    {{ implode('、', $input['available_times']) }}
                    @foreach ($input['available_times'] as $slot)
                        <input type="hidden" name="available_times[]" value="{{ $slot }}">
                    @endforeach
                @else
                    なし
                @endif
            </div>

            <div class="mb-4">
                <strong>ジャンル</strong><br> {{ $genres[$input['genre_id']] ?? '未選択' }}
                <input type="hidden" name="genre_id" value="{{ $input['genre_id'] }}">
            </div>

            <div class="mb-4">
                <strong>メニュー</strong><br>
                @if (!empty($input['menu_items']))
                    {{ implode('、', $input['menu_items']) }}
                    @foreach ($input['menu_items'] as $item)
                        <input type="hidden" name="menu_items[]" value="{{ $item }}">
                    @endforeach
                @else
                    なし
                @endif
            </div>

            <div class="mb-4">
                <strong>支払い方法</strong><br>
                @if (!empty($input['payment_methods']))
                    {{ implode('、', $input['payment_methods']) }}
                    @foreach ($input['payment_methods'] as $method)
                        <input type="hidden" name="payment_methods[]" value="{{ $method }}">
                    @endforeach
                @else
                    なし
                @endif
            </div>
        </div>

        {{-- メイン画像 --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Photo</h3>

            <div class="mb-4">
                <strong>メイン画像</strong><br>
                @if (!empty($input['main_image_path']))
                    <img src="{{ asset('storage/' . $input['main_image_path']) }}" class="w-48 h-48 object-cover mt-2">
                @else
                    なし
                @endif
                <input type="hidden" name="main_image_path" value="{{ $input['main_image_path'] ?? '' }}">
            </div>

            <div class="mb-4">
                <strong>カテゴリ画像</strong><br>
                @php $categoryImages = $input['category_images_path'] ?? []; @endphp
                @if (count($categoryImages) > 0)
                    @foreach ($categoryImages as $category => $paths)
                        <div class="mb-4">
                            <div class="font-bold">{{ $category }}</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($paths as $path)
                                    <img src="{{ asset('storage/' . $path) }}" class="w-32 h-32 object-cover rounded">
                                    <input type="hidden" name="category_images_path[{{ $category }}][]" value="{{ $path }}">
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @else
                    なし
                @endif
            </div>
        </div>

        {{-- タグ --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Facility information</h3>

            @php
                $grouped = $groupedTags ?? [];
            @endphp

            @if (!empty($grouped))
                @foreach ($grouped as $category => $tags)
                    <div class="mb-4">
                        <div class="bg-[#F7EBD6] px-3 py-1 rounded font-bold mb-2">{{ $category }}</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                                <span class="text-sm text-[#4A3C31]">{{ $tag }}</span>
                                <input type="hidden" name="tags[]" value="{{ $tag }}">
                                @if ($category !== 'その他')
                                    <input type="hidden" name="tag_categories[{{ $tag }}]" value="{{ $category }}">
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-sm text-[#4A3C31]">なし</p>
            @endif
        </div>

        {{-- 地図 --}}
        @php
            $mapLatitude = $input['latitude'] ?? '';
            $mapLongitude = $input['longitude'] ?? '';
            $hasMapCoordinates = filled($mapLatitude) && filled($mapLongitude);
            $mapQuery = $hasMapCoordinates ? "{$mapLatitude},{$mapLongitude}" : ($input['address'] ?? '東京駅');
            $googleMapsKey = config('services.google_maps.key');
        @endphp
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Map</h3>
            @if ($googleMapsKey && $hasMapCoordinates)
                <div id="map" class="w-full h-64 rounded-lg bg-[#F7EBD6]"></div>
            @else
                <iframe
                    src="https://www.google.com/maps?q={{ rawurlencode($mapQuery) }}&z=17&output=embed"
                    class="w-full h-64 rounded-lg border-0 bg-[#F7EBD6]"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                    title="地図プレビュー">
                </iframe>
            @endif
            <input type="hidden" name="latitude" id="latitude" value="{{ $mapLatitude }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ $mapLongitude }}">
        </div>

        {{-- ボタン --}}
        <div class="text-center flex justify-center gap-8">
            <button type="button"
                onclick="document.getElementById('backForm').submit();"
                class="bg-white text-[#4A3C31] px-10 py-3 rounded-full text-base border">
                Back
            </button>

            <button type="submit"
                class="bg-[#4A3C31] text-white px-10 py-3 rounded-full text-base">
                Post
            </button>
        </div>
    </form>
</div>

{{-- Google Maps --}}
<script>
    function initMap() {
        const lat = parseFloat(document.getElementById('latitude').value);
        const lng = parseFloat(document.getElementById('longitude').value);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

        const location = { lat: lat, lng: lng };
        const map = new google.maps.Map(document.getElementById('map'), { center: location, zoom: 17 });
        const marker = new google.maps.Marker({ position: location, map: map });
    }
    window.initMap = initMap;
</script>
@if (config('services.google_maps.key') && $hasMapCoordinates)
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap" async defer></script>
@endif

@endsection
