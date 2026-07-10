@php
    $isAdminSession = auth('admin')->check() && ! auth()->check();
    $accountRoute = $isAdminSession ? route('admin.dashboard') : route('mypage');
    $accountLabel = $isAdminSession ? 'Dashboard' : 'Mypage';
    $logoutRoute = $isAdminSession ? route('admin.logout') : route('logout');
@endphp
<footer class="border-t border-[#eadfc8] bg-[#f7eddd] py-12 text-[#4a3c31]">
    <div class="fameal-shell flex flex-col gap-8 md:flex-row md:items-center md:justify-between">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#4a3c31] text-base font-black text-white">F</span>
                <span class="text-2xl font-black">fameal</span>
            </a>
            <p class="mt-3 max-w-md text-sm leading-7 text-[#756758]">
                子育て家族の外食をもっと楽しく。安心して食事を楽しめるお店を見つけよう。
            </p>
        </div>

        <nav class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-bold">
            <a href="{{ route('home') }}" class="hover:text-[#a36f45]">Top</a>
            <a href="{{ route('spot.list') }}" class="hover:text-[#a36f45]">All</a>
            <a href="{{ route('spot.favorite_ranking') }}" class="hover:text-[#a36f45]">Popular</a>
            <a href="{{ $accountRoute }}" class="hover:text-[#a36f45]">{{ $accountLabel }}</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-footer').submit();" class="hover:text-[#a36f45]">Logout</a>
        </nav>
    </div>

    <div class="fameal-shell mt-8 text-xs font-semibold text-[#8d7b68]">
        &copy; 2025 Fameal All rights reserved.
    </div>

    <form id="logout-form-footer" action="{{ $logoutRoute }}" method="POST" class="hidden">
        @csrf
    </form>
</footer>
