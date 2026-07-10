@props(['images'])

@if ($images->isNotEmpty())
    <div class="mt-3 grid grid-cols-3 gap-2 sm:grid-cols-4">
        @foreach ($images as $image)
            <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener" class="group block overflow-hidden rounded-lg border border-[#EEE1CF] bg-[#FBF4EA]">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="レビュー投稿画像" class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105">
            </a>
        @endforeach
    </div>
@endif