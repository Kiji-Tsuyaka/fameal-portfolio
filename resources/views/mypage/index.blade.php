@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 space-y-8">

    <h2 class="text-3xl font-bold text-center text-[#4A3C31] mb-8">Mypage</h2>

    {{-- ▼ タブボタン --}}
    <div class="flex justify-center space-x-10 border-b border-[#4A3C31]">
        <button id="tabButton-spots" onclick="switchTab('spots')"
            class="px-5 py-4 rounded-t-lg font-bold text-[#4A3C31] border border-[#4A3C31] border-b-0 bg-[#BFC9BD]">
            スポット投稿管理
        </button>
        <button id="tabButton-reviews" onclick="switchTab('reviews')"
            class="px-5 py-4 rounded-t-lg font-bold text-[#4A3C31] border border-[#4A3C31] border-b-0">
            レビュー投稿管理
        </button>
        <button id="tabButton-favorites" onclick="switchTab('favorites')"
            class="px-5 py-4 rounded-t-lg font-bold text-[#4A3C31] border border-[#4A3C31] border-b-0">
            お気に入り管理
        </button>
    </div>

    {{-- ▼ スポット投稿 --}}
    <div id="tab-spots" class="tab-content">
        @forelse ($spots as $index => $spot)
            <div onclick="location.href='{{ route('spot.show', $spot->id) }}'"
                class="cursor-pointer bg-white rounded-xl shadow-md p-4 mb-4 flex items-center space-x-4 {{ $index >= 5 ? 'hidden extra-spot' : '' }}">

                <img src="{{ asset('storage/' . $spot->main_image_path) }}"
                    class="w-24 h-24 object-cover rounded-lg" alt="spot">

                <div class="flex-1">
                    <div class="font-bold text-lg text-[#4A3C31]">{{ $spot->name }}</div>
                    <div class="text-sm text-[#4A3C31]">{{ $spot->address }}</div>

                    {{-- ▼ 営業時間 / ジャンル / メニュー（追加） --}}
                    @php
                        $available = is_array($spot->available_times)
                            ? implode('・', $spot->available_times)
                            : $spot->available_times;
                    @endphp
                    <p class="text-sm text-[#4A3C31]">
                        {{ $available ?: '時間未設定' }} /
                        {{ $spot->genre->name ?? 'ジャンル未設定' }} ＞
                        {{ collect($spot->menu_items)->implode('・') ?: 'メニュー未設定' }}
                    </p>
                </div>

                <a href="{{ route('spot.edit', $spot->id) }}"
                  onclick="event.stopPropagation();"
                  class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-1 rounded-full text-sm">
                     <i class="fas fa-pen mr-1"></i> 編集する
                </a>
            </div>
        @empty
            <p class="text-center text-[#4A3C31]">投稿したスポットはありません。</p>
        @endforelse

        @if ($spots->count() > 5)
            <div class="text-center mt-4">
                <button onclick="toggleMore('spot')" class="text-[#4A3C31] font-bold hover:underline" id="moreSpotBtn">
                    more<br><i class="fas fa-angle-down text-xl"></i>
                </button>
            </div>
        @endif
    </div>

    {{-- ▼ レビュー投稿 --}}
    <div id="tab-reviews" class="tab-content hidden">
        @forelse ($reviews as $index => $review)
            <div class="bg-white rounded-xl shadow-md p-4 mb-4 {{ $index >= 5 ? 'hidden extra-review' : '' }}">
                <div class="flex justify-between items-center mb-2">
                    <div class="font-bold text-[#4A3C31]">{{ $review->spot->name ?? '不明なスポット' }}</div>
                    <div class="text-sm text-[#4A3C31]">{{ $review->created_at->format('Y/m/d') }}</div>
                </div>
                <div class="text-yellow-500 mb-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                    @endfor
                    <span class="text-sm text-[#4A3C31] ml-2">{{ $review->rating }}</span>
                </div>
                <p class="text-[#4A3C31] text-sm leading-relaxed">{{ $review->comment }}</p>
                <x-review-images :images="$review->images" />
            </div>
        @empty
            <p class="text-center text-[#4A3C31]">投稿したレビューはありません。</p>
        @endforelse

        @if ($reviews->count() > 5)
            <div class="text-center mt-4">
                <button onclick="toggleMore('review')" class="text-[#4A3C31] font-bold hover:underline" id="moreReviewBtn">
                    more<br><i class="fas fa-angle-down text-xl"></i>
                </button>
            </div>
        @endif
    </div>

    {{-- ▼ お気に入り --}}
    <div id="tab-favorites" class="tab-content hidden">
        @forelse ($favorites as $index => $favorite)
            @php $spot = $favorite->spot; @endphp
            @if ($spot)
                <a href="{{ route('spot.show', $spot->id) }}" class="block bg-white rounded-xl shadow-md p-4 mb-4 flex items-center space-x-4 {{ $index >= 5 ? 'hidden extra-favorite' : '' }}">
                    <img src="{{ asset('storage/' . $spot->main_image_path) }}"
                        class="w-24 h-24 object-cover rounded-lg" alt="spot">
                    <div class="flex-1">
                        <div class="font-bold text-lg text-[#4A3C31]">{{ $spot->name }}</div>
                        <div class="text-sm text-[#4A3C31]">{{ $spot->address }}</div>
                        <div class="text-sm text-[#4A3C31]">{{ $spot->open_hours }} / {{ $spot->genre->name ?? '' }}</div>
                    </div>
                </a>
            @endif
        @empty
            <p class="text-center text-[#4A3C31]">お気に入りに追加したスポットはありません。</p>
        @endforelse

        @if ($favorites->count() > 5)
            <div class="text-center mt-4">
                <button onclick="toggleMore('favorite')" class="text-[#4A3C31] font-bold hover:underline" id="moreFavoriteBtn">
                    more<br><i class="fas fa-angle-down text-xl"></i>
                </button>
            </div>
        @endif
    </div>

    {{-- ▼ 削除依頼リンク --}}
    <div class="text-right mt-12 text-[12px]">
        <a href="{{ route('deletion.request') }}"
           class="inline-block text-[#4A3C31] font-bold hover:underline">
            投稿の削除依頼はこちら
        </a>
    </div>

</div>

{{-- ▼ JSだけでスタイル制御 --}}
<script>
    function switchTab(tab) {
      document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
      document.getElementById('tab-' + tab).classList.remove('hidden');

      const tabs = ['spots', 'reviews', 'favorites'];
      tabs.forEach(type => {
          const btn = document.getElementById('tabButton-' + type);
          if (type === tab) {
              btn.classList.add('bg-[#BFC9BD]');
          } else {
              btn.classList.remove('bg-[#BFC9BD]');
          }
      });
  }

    function toggleMore(type) {
        const hiddenItems = document.querySelectorAll('.extra-' + type);
        hiddenItems.forEach(el => el.classList.toggle('hidden'));

        const button = document.getElementById('more' + capitalize(type) + 'Btn');
        if (button.innerText.includes('more')) {
            button.innerHTML = 'less<br><i class="fas fa-angle-up text-xl"></i>';
        } else {
            button.innerHTML = 'more<br><i class="fas fa-angle-down text-xl"></i>';
        }
    }

    function capitalize(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
</script>
@endsection