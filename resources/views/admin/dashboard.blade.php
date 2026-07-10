@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-12 space-y-8">

    <h2 class="text-3xl font-bold text-center text-[#4A3C31] mb-8">Dashboard</h2>

    {{-- ▼ タブボタン --}}
    <div class="flex justify-center space-x-10 border-b border-[#4A3C31]">
        <button id="tabButton-users" onclick="switchTab('users')"
            class="px-5 py-4 rounded-t-lg font-bold text-[#4A3C31] border border-[#4A3C31] border-b-0 bg-[#BFC9BD]">
            ユーザー管理
        </button>
        <button id="tabButton-spots" onclick="switchTab('spots')"
            class="px-5 py-4 rounded-t-lg font-bold text-[#4A3C31] border border-[#4A3C31] border-b-0">
            スポット投稿管理
        </button>
    </div>

    {{-- ▼ ユーザー管理 --}}
    <div id="tab-users" class="tab-content">
        @forelse ($users as $index => $user)
            <div class="bg-white rounded-xl shadow-md p-4 mb-4 flex flex-col md:flex-row md:items-center justify-between {{ $index >= 5 ? 'hidden extra-user' : '' }}">
                {{-- ▼ 追加：アイコン表示部分 --}}
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('img/user.png') }}" alt="User Icon" class="w-10 h-10 rounded-full object-cover">

                    {{-- ▼ ユーザー情報 --}}
                    <div>
                        <div class="font-bold text-[#4A3C31] text-lg">{{ $user->name }}（{{ $user->kana }}）</div>
                        <div class="text-sm text-[#4A3C31]">{{ $user->email }}</div>
                        <div class="text-sm text-[#4A3C31]">{{ $user->tel }} / {{ $user->zip }} / {{ $user->address }}</div>
                    </div>
                </div>

                <div class="mt-2 md:mt-0 flex items-center space-x-4">
                {{-- ▼ 非表示ボタン --}}
                    <form method="POST" action="{{ route('admin.users.hide', $user->id) }}">
                        @csrf
                        @method('PATCH')
                        <button class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-1 rounded-full text-sm">非表示</button>
                    </form>

                    {{-- ▼ 削除ボタン --}}
                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('本当に削除しますか？')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-1 rounded-full text-sm">削除</button>
                    </form>

                    {{-- ▼ 登録日 --}}
                    <span class="text-sm text-gray-600">登録日：{{ $user->created_at->format('Y/m/d') }}</span>
                </div>
            </div>
        @empty
            <p class="text-center text-[#4A3C31]">一般ユーザーが登録されていません。</p>
        @endforelse

        @if ($users->count() > 5)
            <div class="text-center mt-4">
                <button onclick="toggleMore('user')" class="text-[#4A3C31] font-bold hover:underline" id="moreUserBtn">
                    more<br><i class="fas fa-angle-down text-xl"></i>
                </button>
            </div>
        @endif
    </div>


    {{-- ▼ スポット投稿管理 --}}
    <div id="tab-spots" class="tab-content hidden">
        @php $spotIndex = 0; @endphp
        @forelse ($users as $user)
            @foreach ($user->spots->where('is_deleted', 0) as $spot)
                <div class="bg-white rounded-xl shadow-md p-4 mb-4 {{ $spotIndex >= 5 ? 'hidden extra-spot' : '' }}">

                    {{-- ▼ 上段：スポット情報 --}}
                    <div class="flex justify-between items-center">
                        <div class="flex items-start space-x-4">
                            {{-- メイン画像 --}}
                            <img src="{{ asset('storage/' . $spot->main_image_path) }}"
                                class="w-24 h-24 object-cover rounded-lg" alt="spot">

                            {{-- スポット情報 --}}
                            <div>
                                <div class="font-bold text-lg text-[#4A3C31]">{{ $spot->name }}</div>
                                <div class="text-sm text-[#4A3C31]">{{ $spot->address }}</div>
                                <div class="text-sm text-[#4A3C31]">
                                    {{ $spot->open_hours }} / {{ $spot->genre->name ?? 'ジャンル不明' }}
                                </div>
                            </div>
                        </div>

                        {{-- ▼ ボタン + 投稿者情報 --}}
                        <div class="flex items-center space-x-6">
                            <div class="flex space-x-2">
                                {{-- 編集 --}}
                                <a href="{{ route('spot.edit', $spot->id) }}"
                                class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-1 rounded-full text-sm hover:bg-[#A8B2A3]">編集</a>

                                {{-- 非表示 --}}
                                <form method="POST" action="{{ route('admin.spots.hide', $spot->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-1 rounded-full text-sm hover:bg-[#A8B2A3]">
                                        非表示
                                    </button>
                                </form>

                                {{-- 削除 --}}
                                <form method="POST" action="{{ route('admin.spots.destroy', $spot->id) }}"
                                    onsubmit="return confirm('本当に削除しますか？')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-[#BFC9BD] text-[#4A3C31] px-3 py-1 rounded-full text-sm hover:bg-[#A8B2A3]">
                                        削除
                                    </button>
                                </form>
                            </div>
                            <div class="text-right text-sm text-gray-500">
                                投稿者：{{ $user->name }}（{{ $user->email }}）
                            </div>
                        </div>
                    </div>

                    {{-- ▼ レビュー一覧（最大3件＋moreボタン） --}}
                    @if ($spot->reviews->count())
                        <div class="mt-4 ml-28 text-sm text-[#4A3C31] space-y-3">
                            @foreach ($spot->reviews->sortByDesc('created_at')->values() as $i => $review)
                                <div class="bg-[#F7F7F7] p-3 rounded-lg border border-[#DDD] {{ $i >= 3 ? 'hidden extra-review-' . $spot->id : '' }}">
                                    <div class="flex justify-between items-center">
                                        <div class="font-bold">{{ $review->user->name ?? '匿名' }}</div>
                                        <div class="flex items-center text-yellow-400">
                                            @for ($j = 1; $j <= 5; $j++)
                                                <i class="fas fa-star{{ $j <= $review->rating ? '' : '-o' }}"></i>
                                            @endfor
                                            <span class="ml-2 text-sm text-[#4A3C31]">{{ $review->rating }}</span>
                                        </div>
                                    </div>
                                    <p class="text-[#4A3C31] mt-1">{{ $review->comment }}</p>
                                    <x-review-images :images="$review->images" />

                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}"
                                        onsubmit="return confirm('このレビューを削除しますか？')"
                                        class="text-right mt-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs bg-[#BFC9BD] text-[#4A3C31] px-3 py-1 rounded-full">
                                            レビュー削除
                                        </button>
                                    </form>
                                </div>
                            @endforeach

                            @if ($spot->reviews->count() > 3)
                                <div class="text-center mt-2">
                                    <button onclick="toggleMoreReviews({{ $spot->id }})" class="text-[#4A3C31] font-bold hover:underline">
                                        more<br><i class="fas fa-angle-down text-xl"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                @php $spotIndex++; @endphp
            @endforeach
        @empty
            <p class="text-center text-[#4A3C31]">投稿されたスポットはありません。</p>
        @endforelse

        @if ($spotIndex > 5)
            <div class="text-center mt-4">
                <button onclick="toggleMore('spot')" class="text-[#4A3C31] font-bold hover:underline" id="moreSpotBtn">
                    more<br><i class="fas fa-angle-down text-xl"></i>
                </button>
            </div>
        @endif
    </div>

{{-- ▼ JSでタブ制御 --}}
<script>
    function switchTab(tab) {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
        document.getElementById('tab-' + tab).classList.remove('hidden');

        const tabs = ['users', 'spots'];
        tabs.forEach(type => {
            const btn = document.getElementById('tabButton-' + type);
            if (type === tab) {
                btn.classList.add('bg-[#BFC9BD]');
            } else {
                btn.classList.remove('bg-[#BFC9BD]');
            }
        });


    }

    document.addEventListener('DOMContentLoaded', () => {
        switchTab('users');
    });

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

    function toggleMoreReviews(spotId) {
        const items = document.querySelectorAll(`.extra-review-${spotId}`);
        items.forEach(el => el.classList.toggle('hidden'));

        const btn = event.currentTarget;
        if (btn.innerText.includes('more')) {
            btn.innerHTML = 'less<br><i class="fas fa-angle-up text-xl"></i>';
        } else {
            btn.innerHTML = 'more<br><i class="fas fa-angle-down text-xl"></i>';
        }
    }

    function capitalize(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
</script>
@endsection