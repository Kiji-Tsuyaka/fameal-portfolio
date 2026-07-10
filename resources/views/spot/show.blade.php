@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 space-y-12">
    @php
        $canEditSpot = auth()->check() || auth('admin')->check();
    @endphp

    {{-- ヘッダー・スポット名・評価・編集ボタンなど --}}
    <div class="bg-white rounded-xl p-6 shadow-md">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 w-full">

            {{-- 左：店舗名 --}}
            <div class="flex items-center h-full">
                <h2 class="text-3xl font-bold text-[#4A3C31] font-m-plus-rounded">
                    {{ $spot->name }}
                </h2>
            </div>

            {{-- 右：レビュー＋編集（同じ行に並べる）＋お気に入り（下段） --}}
            <div class="flex flex-col items-end">

                {{-- 上段：レビュー＋編集ボタン（横並び・中央揃え） --}}
                <div class="flex items-center gap-4">
                    {{-- レビュー --}}
                    @php
                        $average = $spot->reviews->avg('rating');
                        $count = $spot->reviews->count();
                    @endphp
                    <div class="text-[#4A3C31] flex items-center text-base">
                        <i class="fas fa-star text-yellow-400 mr-1"></i>
                        {{ $count > 0 ? number_format($average, 1) : '-' }}（{{ $count }}件）
                    </div>

                    {{-- 編集ボタン --}}
                    @if ($canEditSpot)
                        <a href="{{ route('spot.edit', $spot->id) }}"
                        class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-2 rounded-full text-sm inline-flex items-center">
                            <i class="fas fa-pen mr-1"></i> 編集する
                        </a>
                    @endif
                </div>

                {{-- お気に入りボタン＋お気に入り数 --}}
                @auth
                    <div class="flex flex-col items-center mt-2">

                        {{-- お気に入りボタン（非同期） --}}
                        <button type="button"
                            class="favorite-btn text-xl hover:scale-110 transition"
                            data-spot-id="{{ $spot->id }}"
                            data-favorited="{{ $user->favorites && $user->favorites->contains('spot_id', $spot->id) ? 'true' : 'false' }}"
                        >
                            @if ($user->favorites && $user->favorites->contains('spot_id', $spot->id))
                                <i class="fas fa-heart text-red-500"></i>
                            @else
                                <i class="far fa-heart text-gray-400"></i>
                            @endif
                        </button>

                        {{-- お気に入り数 --}}
                        @php
                            $favoritesCount = $spot->favorites_count ?? $spot->favorites->count();
                        @endphp
                        <span class="favorite-count text-sm text-[#4A3C31] mt-1">
                            {{ $favoritesCount }}
                        </span>
                    </div>
                @endauth
            </div>
        </div>

        <p class="text-[#4A3C31] text-sm mt-2">{{ $spot->address }}</p>
        @php
            // 配列を文字列に変換する。空なら空文字列
            $available = is_array($spot->available_times)
                ? implode('・', $spot->available_times)
                : $spot->available_times;
        @endphp

        <p class="text-[#4A3C31] text-sm">
            {{ $available ?: '時間未設定' }} /
            {{ $spot->genre->name ?? 'ジャンル未設定' }} ＞
            {{ collect($spot->menu_items)->implode('・') ?: 'メニュー未設定' }}
        </p>
    </div>

    {{-- Photo Block --}}
    <div class="bg-white rounded-xl p-6 shadow-md">
        <h3 class="text-2xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Photo</h3>

        {{-- メイン画像 --}}
        <div class="mb-6 text-center">
            @if ($spot->main_image_path)
                @if (Storage::disk('public')->exists($spot->main_image_path))
                    <img src="{{ asset('storage/' . $spot->main_image_path) }}" class="mx-auto rounded-lg w-[90%] max-w-full h-[500px] object-cover shadow">
                @else
                    <p class="text-sm text-red-500">ストレージ上にファイルが存在しません</p>
                @endif
            @else
                <p class="text-sm text-red-500">main_image_path が設定されていません</p>
            @endif
        </div>


        {{-- カテゴリ画像 --}}
        @foreach ($spot->images->groupBy('category') as $category => $images)
            @php
                $categorySlug = \Illuminate\Support\Str::slug($category);
            @endphp

            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <div class="font-bold text-[#4A3C31]">{{ $category }}</div>
                    <div class="text-sm text-[#4A3C31]">{{ $images->count() }}枚の写真</div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach ($images as $index => $image)
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                            class="rounded-lg w-full h-32 object-cover cursor-pointer {{ $index >= 4 ? 'hidden extra-' . $categorySlug : '' }}"
                            onclick="showModal('{{ asset('storage/' . $image->image_path) }}')">
                    @endforeach
                </div>

                @if ($images->count() > 4)
                    <div class="text-center mt-2">
                        <button onclick="toggleMore('{{ $categorySlug }}')" class="text-[#4A3C31] font-bold hover:underline">
                            more<br><i class="fas fa-angle-down ml-1 text-xl"></i>
                        </button>
                    </div>
                @endif
            </div>
        @endforeach
    </div>


    {{-- Shop Information Block --}}
    <div class="bg-white rounded-xl p-6 shadow-md">
        <h3 class="text-2xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Shop information</h3>
        <div class="text-[#4A3C31] grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><strong>営業時間</strong><br>{{ $spot->open_hours }}</div>
            <div><strong>電話番号</strong><br>{{ $spot->tel }}</div>
            <div><strong>定休日</strong><br>{{ $spot->holidays }}</div>
            <div><strong>駐車場</strong><br>{{ $spot->parking }}</div>
            <div><strong>アクセス</strong><br>{{ $spot->access }}</div>
            <div><strong>支払い方法</strong><br>
                @foreach ($spot->payment_methods as $method)
                    <span class="block">{{ $method }}</span>
                @endforeach
            </div>
        </div>
        <div class="flex space-x-4 mt-4">
            @if($spot->website)
                <a href="{{ $spot->website }}" class="text-[#4A3C31] text-2xl hover:underline" target="_blank"><i class="fas fa-desktop"></i></a>
            @endif
            @if($spot->instagram)
                <a href="{{ $spot->instagram }}" class="text-[#4A3C31] text-2xl hover:underline" target="_blank"><i class="fab fa-instagram"></i></a>
            @endif
        </div>
    </div>

    {{-- Facility Block --}}
    <div class="bg-white rounded-xl p-6 shadow-md">
        <h3 class="text-2xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Facility information</h3>

        @php
            $grouped = collect($spot->tags)
                ->sortBy(fn($tag) => $tag->sort_order ?? 999)
                ->groupBy('category');
        @endphp

        @foreach ($grouped as $group => $tags)
            @if ($group === 'その他')
                @continue
            @endif
            <div class="mb-4">
                <div class="bg-[#F7EBD6] px-3 py-1 rounded font-bold mb-2">{{ $group }}</div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($tags as $tag)
                        <span class="bg-white text-[#4A3C31] px-3 py-1 rounded-full text-sm">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>


    {{-- Map Block --}}
    @php
        $hasCoordinates = filled($spot->latitude) && filled($spot->longitude);
        $googleMapsKey = config('services.google_maps.key');
        $mapQuery = $hasCoordinates ? $spot->latitude . ',' . $spot->longitude : $spot->address;
        $canShowMap = filled($mapQuery);
        $googleMapsUrl = $canShowMap
            ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($mapQuery)
            : null;
        $embedMapUrl = $canShowMap
            ? 'https://www.google.com/maps?q=' . rawurlencode($mapQuery) . '&z=17&output=embed'
            : null;
    @endphp
    <div class="bg-white rounded-xl p-6 shadow-md">
        <h3 class="text-2xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Map</h3>

        @if ($canShowMap)
            @if ($googleMapsKey && $hasCoordinates)
                <div id="map" class="w-full h-64 rounded-lg bg-[#F7EBD6]"></div>
            @else
                <iframe
                    src="{{ $embedMapUrl }}"
                    class="w-full h-64 rounded-lg border-0 bg-[#F7EBD6]"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                    title="{{ $spot->name }} の地図">
                </iframe>
            @endif

            <div class="mt-3">
                <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-bold text-[#4A3C31] hover:text-[#a36f45]">
                    Google Mapsで開く <i class="fas fa-arrow-up-right-from-square text-xs"></i>
                </a>
            </div>

            <input type="hidden" id="latitude" value="{{ $spot->latitude }}">
            <input type="hidden" id="longitude" value="{{ $spot->longitude }}">
        @else
            <div class="rounded-lg border border-dashed border-[#d8c7b4] bg-[#fbf5ec] p-8 text-center text-sm text-[#756758]">
                地図を表示するための住所が未登録です。
            </div>
        @endif
    </div>

    {{-- モーダル --}}
    <div id="imageModal" class="fixed top-0 left-0 right-0 bottom-0 flex justify-center items-center hidden z-[9999]">
        <div class="relative">
            <img id="modalImage" src="" class="max-w-[90vw] max-h-[90vh] rounded-lg shadow-lg">
            {{-- ×ボタン --}}
            <button onclick="closeModal()"
                    class="absolute -top-4 -right-4 bg-white text-black text-3xl font-extrabold rounded-full w-10 h-10 flex items-center justify-center shadow-md hover:bg-[#BFC9BD] hover:text-white transition duration-200">
                &times;
            </button>
        </div>
    </div>

    {{-- Review Block --}}
    <div class="bg-white rounded-xl p-6 shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-2xl font-bold text-[#4A3C31] font-m-plus-rounded">Review</h3>

            @auth
                <a href="{{ route('review.create', ['spot_id' => $spot->id]) }}"
                class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-2 rounded-full text-sm inline-flex items-center">
                    <i class="fas fa-pen mr-1"></i> レビューを書く
                </a>
            @endauth
        </div>

        @forelse($spot->reviews->sortByDesc('created_at')->values() as $index => $review)
            <div class="border-t border-[#DDD] py-4 {{ $index >= 3 ? 'hidden extra-review' : '' }}">
                {{-- 上段：名前＋星評価（左）、日付（右） --}}
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2 text-base text-[#4A3C31]">
                        <span class="font-bold">{{ $review->user->name ?? '匿名' }}</span>
                        <div class="flex items-center text-yellow-500 text-base">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                            @endfor
                            <span class="ml-1 text-[#4A3C31] text-sm">{{ $review->rating }}</span>
                        </div>
                    </div>
                    <div class="text-sm text-[#4A3C31] ml-auto">
                        {{ $review->created_at->format('Y/m/d') }}
                    </div>
                </div>

                {{-- 下段：コメント --}}
                <div class="text-[#4A3C31] text-sm leading-relaxed mt-1 mb-2">
                    {{ $review->comment }}
                </div>

                <x-review-images :images="$review->images" />

                {{-- Good（いいね）ボタン --}}
                <div class="text-sm text-[#4A3C31] flex items-center gap-2">
                    @auth
                        <button type="button"
                            class="like-btn flex items-center space-x-1 hover:scale-110 transition"
                            data-review-id="{{ $review->id }}"
                            data-liked="{{ $review->likedByUsers->contains(auth()->user()) ? 'true' : 'false' }}">
                            @if ($review->likedByUsers->contains(auth()->user()))
                                <i class="fas fa-thumbs-up text-[#BFC9BD]"></i>
                            @else
                                <i class="far fa-thumbs-up"></i>
                            @endif
                            <span class="like-count">{{ $review->likedByUsers->count() }}</span>
                        </button>
                    @else
                        <div class="flex items-center space-x-1 text-gray-400">
                            <i class="far fa-thumbs-up"></i>
                            <span>{{ $review->likedByUsers->count() }}</span>
                        </div>
                    @endauth
                </div>
            </div>
        @empty
            <p class="text-sm text-[#4A3C31]">レビューはまだ投稿されていません。</p>
        @endforelse

        @if($spot->reviews->count() > 3)
            <div class="text-center mt-4">
                <button onclick="toggleMoreReviews()" class="text-[#4A3C31] font-bold hover:underline" id="moreReviewBtn">
                    more<br><i class="fas fa-angle-down text-xl"></i>
                </button>
            </div>
        @endif
    </div>
</div>

<script>
function initMap() {
    const lat = parseFloat(document.getElementById('latitude').value);
    const lng = parseFloat(document.getElementById('longitude').value);
    const location = { lat: lat, lng: lng };
    const map = new google.maps.Map(document.getElementById('map'), { center: location, zoom: 17 });
    new google.maps.Marker({ position: location, map: map });
}
window.initMap = initMap;

    function showModal(src) {
        const modal = document.getElementById('imageModal');
        const img = document.getElementById('modalImage');
        img.src = src;
        modal.classList.remove('hidden');
    }
    function closeModal() {
        document.getElementById('imageModal').classList.add('hidden');
    }

    function toggleMore(categorySlug) {
        const hiddenImages = document.querySelectorAll('.extra-' + categorySlug);
        hiddenImages.forEach(img => img.classList.toggle('hidden'));

        const button = event.currentTarget;
        if (button.innerText.includes('more')) {
            button.innerHTML = 'less<br><i class="fas fa-angle-up ml-1 text-xl"></i>';
        } else {
            button.innerHTML = 'more<br><i class="fas fa-angle-down ml-1 text-xl"></i>';
        }
    }

    function toggleMoreReviews() {
        const hiddenReviews = document.querySelectorAll('.extra-review');
        hiddenReviews.forEach(el => el.classList.toggle('hidden'));

        const button = document.getElementById('moreReviewBtn');
        if (button.innerText.includes('more')) {
            button.innerHTML = 'less<br><i class="fas fa-angle-up text-xl"></i>';
        } else {
            button.innerHTML = 'more<br><i class="fas fa-angle-down text-xl"></i>';
        }
    }
</script>
@if (config('services.google_maps.key') && $hasCoordinates)
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap" async defer></script>
@endif
@endsection
