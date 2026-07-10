<!DOCTYPE html>
<html lang="ja" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>fameal admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="flex min-h-screen flex-col bg-[#fbf5ec] font-sans text-[#3f342b] antialiased">
    <header class="sticky top-0 z-40 border-b border-[#eadfc8]/80 bg-[#fbf5ec]/90 backdrop-blur">
        <div class="fameal-shell flex min-h-20 items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="group inline-flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#4a3c31] text-lg font-black text-white shadow-sm">F</span>
                <span class="text-3xl font-black tracking-normal text-[#3f342b] group-hover:text-[#a36f45]">fameal</span>
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-full bg-[#4a3c31] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#6b573d]">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-[#eadfc8]/80 bg-[#fbf5ec]/90 py-8 text-[#4a3c31]">
        <div class="fameal-shell text-center text-xs font-semibold text-[#8d7b68]">
            &copy; 2025 Fameal All rights reserved.
        </div>
    </footer>
</body>
</html>