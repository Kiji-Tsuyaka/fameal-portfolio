@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 space-y-8">

    <div class="text-center">
        <p class="text-sm font-black uppercase tracking-[0.22em] text-[#a36f45]">Deletion request</p>
        <h2 class="mt-2 text-3xl font-bold text-[#4A3C31] font-m-plus-rounded">投稿の削除依頼</h2>
    </div>

    <div class="mx-auto max-w-2xl">
        <form id="deletionForm" method="POST" action="{{ route('deletion.store') }}"
              class="space-y-6 rounded-xl bg-white p-8 shadow-md">
            @csrf

            <div class="rounded-lg bg-[#F7EBD6] px-4 py-3 text-sm leading-7 text-[#4A3C31]">
                削除したいスポットまたはレビューを選び、理由を入力してください。送信後、管理者へ確認依頼が届きます。
            </div>

            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">投稿の種類</label>
                @error('type')<p class="text-red-500 text-sm mb-1">{{ $message }}</p>@enderror
                <select name="type" id="postType" class="w-full rounded-lg border border-[#d8c7b4] bg-white px-3 py-3 text-[#4A3C31] focus:outline-none focus:ring-2 focus:ring-[#BFC9BD]" onchange="filterPosts()">
                    <option value="spot" {{ old('type') == 'spot' ? 'selected' : '' }}>スポット</option>
                    <option value="review" {{ old('type') == 'review' ? 'selected' : '' }}>レビュー</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">削除希望の投稿</label>
                @error('target_id')<p class="text-red-500 text-sm mb-1">{{ $message }}</p>@enderror
                <select name="target_id" id="targetSelect" class="w-full rounded-lg border border-[#d8c7b4] bg-white px-3 py-3 text-[#4A3C31] focus:outline-none focus:ring-2 focus:ring-[#BFC9BD]">
                    <option value="">選択してください</option>
                    @foreach($spots as $spot)
                        <option value="{{ $spot->id }}" data-type="spot"
                            {{ old('target_id') == $spot->id && old('type') == 'spot' ? 'selected' : '' }}>
                            {{ $spot->name }}
                        </option>
                    @endforeach
                    @foreach($reviews as $review)
                        <option value="{{ $review->id }}" data-type="review"
                            {{ old('target_id') == $review->id && old('type') == 'review' ? 'selected' : '' }}>
                            {{ $review->spot->name }}（レビュー）
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-[#4A3C31] mb-1">理由</label>
                @error('reason')<p class="text-red-500 text-sm mb-1">{{ $message }}</p>@enderror
                <textarea name="reason" rows="6" class="w-full rounded-lg border border-[#d8c7b4] bg-white px-3 py-3 text-[#4A3C31] focus:outline-none focus:ring-2 focus:ring-[#BFC9BD]"
                          placeholder="削除を希望する理由を記載してください">{{ old('reason') }}</textarea>
            </div>
        </form>

        <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="{{ route('mypage') }}" class="rounded-full bg-[#F7EBD6] px-8 py-3 text-sm font-bold text-[#4A3C31] transition hover:bg-[#eadfc8]">
                マイページへ戻る
            </a>
            <button type="button"
                    onclick="document.getElementById('deletionForm').submit();"
                    class="rounded-full bg-[#4A3C31] px-10 py-3 text-sm font-bold text-white transition hover:bg-[#6B573D]">
                送信する
            </button>
        </div>
    </div>
</div>

<script>
    function filterPosts() {
        const type = document.getElementById('postType').value;
        const options = document.getElementById('targetSelect').options;
        for (let i = 0; i < options.length; i++) {
            const opt = options[i];
            if (!opt.getAttribute('data-type')) continue;
            opt.hidden = opt.getAttribute('data-type') !== type;
        }
    }

    document.addEventListener('DOMContentLoaded', filterPosts);
</script>
@endsection