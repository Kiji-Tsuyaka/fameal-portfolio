@props(['spot'])

<a href="{{ route('spot.show', ['id' => $spot->id]) }}"
   class="group grid min-h-[260px] gap-4 rounded-lg border border-[#eee1cf] bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-soft sm:grid-cols-[220px_minmax(0,1fr)]">

    <div class="relative h-52 overflow-hidden rounded-lg bg-[#eadfc8] sm:h-full sm:min-h-[220px]">
        @if ($spot->main_image_path && Storage::disk('public')->exists($spot->main_image_path))
            <img src="{{ asset('storage/' . $spot->main_image_path) }}"
                 alt="{{ $spot->name }}"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="grid h-full min-h-44 place-items-center text-sm font-bold text-[#8d7b68]">
                No Image
            </div>
        @endif

        @php
            $avg = $spot->reviews->avg('rating');
            $reviewCount = $spot->reviews->count();
        @endphp
        <div class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-black text-[#4a3c31] shadow-sm">
            <i class="fas fa-star mr-1 text-[#e6a93f]"></i>
            {{ $reviewCount > 0 ? number_format($avg, 1) : '-' }}
            <span class="ml-1 text-[#8d7b68]">({{ $reviewCount }})</span>
        </div>
    </div>

    <div class="flex min-w-0 flex-col justify-between gap-4">
        <div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-xl font-black leading-snug text-[#3f342b] group-hover:text-[#a36f45]">
                        {{ $spot->name }}
                    </h3>
                    <p class="mt-2 text-sm text-[#756758]">{{ $spot->address }}</p>
                </div>

                @php
                    $favoritesCount = $spot->favorites_count ?? $spot->favorites->count();
                @endphp
                <span class="inline-flex w-fit items-center gap-1 rounded-full bg-[#f7ebd6] px-3 py-1 text-xs font-bold text-[#7a5a3b]">
                    <i class="fas fa-heart text-[#d66b6b]"></i>{{ $favoritesCount }}
                </span>
            </div>

            @php
                $available = is_array($spot->available_times)
                    ? implode('・', $spot->available_times)
                    : $spot->available_times;
            @endphp

            <p class="mt-3 text-sm font-semibold text-[#5f5144]">
                {{ $available ?: '時間未設定' }} /
                {{ $spot->genre->name ?? 'ジャンル未設定' }} ＞
                {{ collect($spot->menu_items)->implode('・') ?: 'メニュー未設定' }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach ($spot->tags->take(6) as $tag)
                <span class="fameal-chip">{{ $tag->name }}</span>
            @endforeach
        </div>
    </div>
</a>
