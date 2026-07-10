@php
    $isAdminSession = auth('admin')->check() && ! auth()->check();
    $accountRoute = $isAdminSession ? route('admin.dashboard') : route('mypage');
    $accountLabel = $isAdminSession ? 'Dashboard' : 'Mypage';
    $logoutRoute = $isAdminSession ? route('admin.logout') : route('logout');
@endphp
<header class="sticky top-0 z-40 border-b border-[#eadfc8]/80 bg-[#fbf5ec]/90 backdrop-blur">
    <div class="fameal-shell flex min-h-20 items-center justify-between">
        <a href="{{ route('home') }}" class="group inline-flex items-center gap-3">
            <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#4a3c31] text-lg font-black text-white shadow-sm">F</span>
            <span class="text-3xl font-black tracking-normal text-[#3f342b] group-hover:text-[#a36f45]">fameal</span>
        </a>

        <nav class="hidden items-center gap-7 md:flex">
            <a href="{{ route('home') }}" class="fameal-link">Top</a>
            <a href="{{ route('spot.list') }}" class="fameal-link">All</a>
            <a href="{{ route('spot.favorite_ranking') }}" class="fameal-link">Popular</a>
            <a href="{{ $accountRoute }}" class="fameal-link">{{ $accountLabel }}</a>
            <a href="{{ route('spot.create') }}" class="rounded-full bg-[#4a3c31] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#6b573d]">Create</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="rounded-full border border-[#4a3c31]/20 bg-white px-5 py-2.5 text-sm font-bold text-[#4a3c31] transition hover:border-[#a36f45] hover:text-[#a36f45]">Logout</a>
        </nav>

        <div class="flex items-center gap-2 md:hidden">
            <a href="{{ $accountRoute }}" class="rounded-full bg-white px-4 py-2 text-sm font-bold text-[#4a3c31] shadow-sm">{{ $accountLabel }}</a>
            <a href="{{ route('spot.create') }}" class="rounded-full bg-[#4a3c31] px-4 py-2 text-sm font-bold text-white">Create</a>
        </div>
    </div>

    <form id="logout-form" action="{{ $logoutRoute }}" method="POST" class="hidden">
        @csrf
    </form>
</header>
