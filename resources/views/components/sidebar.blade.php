<aside class="md:w-1/4">
    {{-- 検索フォーム --}}
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h3 class="text-xl font-bold text-[#4A3C31] mb-4 font-m-plus-rounded">Search</h3>
        <form method="GET" action="{{ route('spot.search') }}">
            <div class="flex">
                <input type="text" name="keyword" placeholder="複数ワードで検索"
                    class="w-full border border-[#BFC9BD] rounded-l-lg px-4 py-2 text-[#4A3C31] focus:outline-none focus:ring-2 focus:ring-[#BFC9BD]">
                <button type="submit"
                    class="bg-[#4A3C31] text-white px-4 rounded-r-lg hover:bg-[#6B573D] transition-colors flex items-center justify-center">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    {{-- カテゴリ一覧 --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-xl font-bold text-[#4A3C31] mb-4 font-m-plus-rounded">Categories</h3>
        {{-- 時間帯別（固定3件、開閉なし） --}}
        <li class="list-none">
            <div class="font-bold text-[#4A3C31] mb-1">時間帯別</div>
            <ul class="pl-4 space-y-1 text-sm text-[#4A3C31] list-none">
                <li><a href="{{ route('spot.list_by_time', ['time' => 'モーニング']) }}">モーニング</a></li>
                <li><a href="{{ route('spot.list_by_time', ['time' => 'ランチ']) }}">ランチ</a></li>
                <li><a href="{{ route('spot.list_by_time', ['time' => 'ディナー']) }}">ディナー</a></li>
            </ul>
        </li>

        {{-- エリア別（地方は固定、都道府県・市区町村は登録済みスポットがあるものだけ表示） --}}
        <li class="list-none">
            <div class="font-bold text-[#4A3C31] mb-1">エリア別</div>
            <ul class="pl-4 space-y-1 text-sm text-[#4A3C31] list-none">
                @foreach (($sidebarAreas ?? []) as $area)
                    <li x-data="{ open: false }">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('spot.area', ['area' => $area['name']]) }}" class="hover:underline">{{ $area['name'] }}</a>
                            @if (count($area['prefectures']) > 0)
                                <button type="button" @click="open = !open" class="text-sm focus:outline-none" aria-label="{{ $area['name'] }}の都道府県を開閉">
                                    <span x-show="!open">V</span>
                                    <span x-show="open">⋀</span>
                                </button>
                            @endif
                        </div>

                        @if (count($area['prefectures']) > 0)
                            <ul x-show="open" x-collapse class="pl-4 mt-2 space-y-1 list-none list-inside">
                                @foreach ($area['prefectures'] as $prefecture)
                                    <li x-data="{ prefectureOpen: false }">
                                        <div class="flex items-center justify-between">
                                            <a href="{{ route('spot.area', ['area' => $prefecture['name']]) }}" class="hover:underline">{{ $prefecture['name'] }}</a>
                                            @if (count($prefecture['cities']) > 0)
                                                <button type="button" @click="prefectureOpen = !prefectureOpen" class="text-sm focus:outline-none" aria-label="{{ $prefecture['name'] }}の市区町村を開閉">
                                                    <span x-show="!prefectureOpen">V</span>
                                                    <span x-show="prefectureOpen">⋀</span>
                                                </button>
                                            @endif
                                        </div>

                                        @if (count($prefecture['cities']) > 0)
                                            <ul x-show="prefectureOpen" x-collapse class="pl-4 mt-2 space-y-1 list-none list-inside">
                                                @foreach ($prefecture['cities'] as $city)
                                                    <li>
                                                        <a href="{{ route('spot.area', ['area' => $prefecture['name'] . $city]) }}" class="hover:underline">{{ $city }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </li>
        @if (($sidebarGenres ?? collect())->isNotEmpty())
            {{-- ジャンル別（登録済みスポットで使われているものだけ表示） --}}
            <li class="list-none">
                <div class="font-bold text-[#4A3C31] mb-1">ジャンル別</div>
                <ul class="pl-4 space-y-1 text-sm text-[#4A3C31] list-none">
                    @foreach ($sidebarGenres as $genre)
                        <li><a href="{{ route('spot.genre', ['genre' => $genre->name]) }}" class="hover:underline">{{ $genre->name }}</a></li>
                    @endforeach
                </ul>
            </li>
        @endif
        {{-- 年齢別（固定表示・アコーディオンなし） --}}
        <li class="list-none">
            <div class="font-bold text-[#4A3C31] mb-1">年齢別</div>
            <ul class="pl-4 space-y-1 text-sm text-[#4A3C31] list-none">
                <li><a href="{{ route('spot.age', ['ageGroup' => '0～3歳']) }}">0～3歳</a></li>
                <li><a href="{{ route('spot.age', ['ageGroup' => '4～6歳']) }}">4～6歳</a></li>
                <li><a href="{{ route('spot.age', ['ageGroup' => '小学校低学年']) }}">小学校低学年</a></li>
                <li><a href="{{ route('spot.age', ['ageGroup' => '小学校中学年']) }}">小学校中学年</a></li>
                <li><a href="{{ route('spot.age', ['ageGroup' => '小学校高学年']) }}">小学校高学年</a></li>
            </ul>
        </li>

        @if (($sidebarServiceTags ?? collect())->isNotEmpty())
            {{-- サービス別（登録済みスポットで選択されているものだけ表示） --}}
            <li class="list-none">
                <div class="font-bold text-[#4A3C31] mb-1">サービス別</div>
                <ul class="pl-4 space-y-1 text-sm text-[#4A3C31] list-none">
                    @foreach ($sidebarServiceTags as $tag)
                        <li><a href="{{ route('spot.service', ['category' => $tag->name]) }}" class="hover:underline">{{ $tag->name }}</a></li>
                    @endforeach
                </ul>
            </li>
        @endif
    </div>
</aside>
