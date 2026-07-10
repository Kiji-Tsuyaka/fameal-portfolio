@props(['categories'])

<aside class="md:w-1/4 bg-white rounded-lg shadow-sm p-6">
    <h3 class="text-xl font-bold text-[#4A3C31] mb-4 font-m-plus-rounded">Categories</h3>
    <ul class="space-y-2">
        @foreach ($categories as $category)
        <li>
            <a href="{{ route('home', ['category' => $category->slug]) }}"
                class="w-full block px-4 py-2 rounded-lg {{ request('category') == $category->slug ? 'bg-[#BFC9BD] text-[#4A3C31]' : 'hover:bg-[#EFE5CB] text-[#4A3C31]' }}">
                <i class="{{ $category->icon }} w-5 mr-2"></i>{{ $category->name }}
            </a>
        </li>
        @endforeach
    </ul>
</aside>