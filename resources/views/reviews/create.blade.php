@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 space-y-12">
    <div class="container mx-auto px-4 space-y-12 max-w-3xl">

        <h2 class="text-3xl font-bold text-[#4A3C31] mb-8 text-center font-m-plus-rounded">Write review</h2>

        {{-- レビューブロック --}}
        <div class="bg-white rounded-xl shadow-md p-8 space-y-6">
            @if ($errors->any())
                <div class="text-red-600 text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>・{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- フォーム本体（ID付けて外部から送信） --}}
            <form id="reviewForm" method="POST" action="{{ route('review.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="spot_id" value="{{ $spot->id }}">

                {{-- 星評価 --}}
                <div>
                    <div class="flex justify-center text-yellow-400 text-2xl space-x-1 mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <label>
                                <input type="radio" name="rating" value="{{ $i }}" class="hidden" {{ old('rating') == $i ? 'checked' : '' }}>
                                <i class="{{ old('rating') >= $i ? 'fas' : 'far' }} fa-star cursor-pointer"></i>
                            </label>
                        @endfor
                    </div>
                </div>

                {{-- 訪問日 --}}
                <div>
                    <label class="block text-[#4A3C31] font-bold mb-1">訪問日</label>
                    <input type="date" name="visited_at" value="{{ old('visited_at') }}"
                        class="w-full border border-[#CCC] rounded px-3 py-2">
                </div>


                {{-- 写真 --}}
                <div>
                    <label class="block text-[#4A3C31] font-bold mb-1">写真</label>
                    <input id="reviewImages" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple
                        class="w-full border border-[#CCC] rounded px-3 py-2 bg-white">
                    <p class="mt-1 text-xs text-[#756758]">料理や席まわりなどの写真を3枚まで投稿できます。</p>
                    <div id="reviewImagePreview" class="mt-3 grid grid-cols-3 gap-2"></div>
                </div>

                {{-- コメント --}}
                <div>
                    <label class="block text-[#4A3C31] font-bold mb-1">コメント</label>
                    <textarea name="comment" rows="5" class="w-full border border-[#CCC] rounded px-3 py-2"
                        placeholder="実際に訪れた感想を入力してください">{{ old('comment') }}</textarea>
                </div>
            </form>
        </div>

        {{-- フォーム外の送信・戻るボタン --}}
        <div class="text-center flex justify-center gap-8">
            {{-- 戻るボタン --}}
            <button type="button"
                onclick="window.location.href='{{ route('spot.show', $spot->id) }}';"
                class="bg-white text-[#4A3C31] px-10 py-3 rounded-full text-base border">
                Back
            </button>

            {{-- 投稿ボタン（form外送信） --}}
            <button type="submit"
                form="reviewForm"
                class="bg-[#4A3C31] text-white px-10 py-3 rounded-full text-base hover:bg-[#6b5a4a] transition">
                Submit
            </button>
        </div>
    </div>
</div>

{{-- 星選択JS --}}
<script>
    document.querySelectorAll('input[name="rating"]').forEach(input => {
        input.addEventListener('change', () => {
            const value = parseInt(input.value);
            const stars = document.querySelectorAll('input[name="rating"] + i');

            stars.forEach((star, index) => {
                star.classList.toggle('fas', index < value);
                star.classList.toggle('far', index >= value);
            });
        });

        if (input.checked) input.dispatchEvent(new Event('change'));
    });

    const reviewImages = document.getElementById('reviewImages');
    const reviewImagePreview = document.getElementById('reviewImagePreview');

    reviewImages?.addEventListener('change', () => {
        reviewImagePreview.innerHTML = '';
        const files = Array.from(reviewImages.files || []).slice(0, 3);

        if ((reviewImages.files?.length || 0) > 3) {
            alert('写真は3枚まで選択できます。');
            reviewImages.value = '';
            return;
        }

        files.forEach((file) => {
            const reader = new FileReader();
            reader.onload = (event) => {
                const img = document.createElement('img');
                img.src = event.target.result;
                img.alt = '選択したレビュー画像';
                img.className = 'aspect-square w-full rounded-lg object-cover border border-[#EEE1CF]';
                reviewImagePreview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });</script>
@endsection