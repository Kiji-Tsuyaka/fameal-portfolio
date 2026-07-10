@extends('layouts.app')

@section('content')
<section class="bg-[#fbf5ec] px-5 py-12 sm:py-16">
    <div class="mx-auto max-w-3xl rounded-lg border border-[#eadfc8] bg-white p-6 shadow-sm sm:p-10">
        <div class="mb-8">
            <p class="text-xs font-black uppercase tracking-[0.22em] text-[#a36f45]">
                Join Fameal
            </p>
            <h1 class="mt-4 text-4xl font-black leading-tight text-[#3f342b]">
                Sign up
            </h1>
        </div>

        <form id="registerForm" method="POST" action="{{ route('register.confirm') }}" class="space-y-6" novalidate>
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-black text-[#4a3c31]">名前</label>
                    @error('name')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>

                <div>
                    <label for="kana" class="mb-2 block text-sm font-black text-[#4a3c31]">名前（フリガナ）</label>
                    @error('kana')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                    <input id="kana" type="text" name="kana" value="{{ old('kana') }}" required
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-black text-[#4a3c31]">メールアドレス</label>
                @error('email')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="tel" class="mb-2 block text-sm font-black text-[#4a3c31]">電話番号</label>
                    @error('tel')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                    <input id="tel" type="text" name="tel" value="{{ old('tel') }}" required
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>

                <div>
                    <label for="zip" class="mb-2 block text-sm font-black text-[#4a3c31]">郵便番号</label>
                    @error('zip')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                    <input id="zip" type="text" name="zip" value="{{ old('zip') }}" required
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>
            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-black text-[#4a3c31]">住所</label>
                @error('address')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                <input id="address" type="text" name="address" value="{{ old('address') }}" required
                    class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-2 block text-sm font-black text-[#4a3c31]">パスワード</label>
                    @error('password')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                    <input id="password" type="password" name="password" autocomplete="new-password" required
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-black text-[#4a3c31]">パスワード確認</label>
                    @error('password_confirmation')<p class="mb-2 text-sm font-bold text-[#b4533f]">{{ $message }}</p>@enderror
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>
            </div>

            <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#4a3c31] px-6 py-3 text-sm font-black text-white transition hover:bg-[#6b573d] focus:outline-none focus:ring-2 focus:ring-[#a36f45] focus:ring-offset-2 sm:w-auto sm:px-10">
                Preview
                <i class="fas fa-arrow-right text-xs"></i>
            </button>
        </form>

        <div class="mt-8 rounded-lg border border-[#eadfc8] bg-[#fbf5ec] p-5 text-sm font-bold text-[#4a3c31] sm:flex sm:items-center sm:justify-between sm:gap-4">
            <p>すでにアカウントをお持ちですか？</p>
            <a href="{{ route('login') }}" class="mt-3 inline-flex rounded-full border border-[#4a3c31]/20 bg-white px-5 py-2.5 text-[#4a3c31] transition hover:border-[#a36f45] hover:text-[#a36f45] sm:mt-0">
                Login
            </a>
        </div>
    </div>
</section>
@endsection