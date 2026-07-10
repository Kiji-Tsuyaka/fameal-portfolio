@extends('layouts.app')

@section('content')
@php
    $pageTitle = $isAdmin ? 'Admin Login' : 'Login';
    $formAction = $isAdmin ? route('admin.login') : route('login');
@endphp

<section class="bg-[#fbf5ec] px-5 py-12 sm:py-16">
    <div class="mx-auto max-w-md rounded-lg border border-[#eadfc8] bg-white p-6 shadow-sm sm:p-10">
        <div class="mb-10">
            <p class="text-xs font-black uppercase tracking-[0.22em] text-[#a36f45]">
                {{ $isAdmin ? 'Fameal Admin' : 'Welcome Back' }}
            </p>
            <h1 class="mt-4 text-4xl font-black leading-tight text-[#3f342b]">
                {{ $pageTitle }}
            </h1>
        </div>

        @if (session('status'))
            <div class="mb-6 rounded-lg border border-[#b7d5bd] bg-[#f0f8f1] px-4 py-3 text-sm font-bold text-[#3f6d45]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-8 rounded-lg border border-[#efb4a6] bg-[#fff1ec] px-4 py-3 text-sm font-bold text-[#9f3f2f]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" autocomplete="off">
            @csrf

            <div class="space-y-10">
                <div>
                    <label for="email" class="mb-3 block text-sm font-black text-[#4a3c31]">メールアドレス</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="off" required autofocus
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3.5 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>

                <div>
                    <label for="password" class="mb-3 block text-sm font-black text-[#4a3c31]">パスワード</label>
                    <input id="password" type="password" name="password" autocomplete="off" required
                        class="w-full rounded-lg border border-[#eadfc8] bg-[#fffdfa] px-4 py-3.5 text-[#3f342b] outline-none transition focus:border-[#a36f45] focus:ring-2 focus:ring-[#eadfc8]">
                </div>
            </div>

            <button type="submit"
                class="mt-12 inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#4a3c31] px-6 py-3.5 text-sm font-black text-white transition hover:bg-[#6b573d] focus:outline-none focus:ring-2 focus:ring-[#a36f45] focus:ring-offset-2">
                Login
                <i class="fas fa-arrow-right text-xs"></i>
            </button>
        </form>

        @unless ($isAdmin)
            <div class="mt-8 rounded-lg border border-[#eadfc8] bg-[#fbf5ec] p-5 text-center text-sm font-bold text-[#4a3c31]">
                <p>はじめて利用する方はこちら</p>
                <a href="{{ route('register') }}" class="mt-3 inline-flex items-center justify-center rounded-full border border-[#4a3c31]/20 bg-white px-5 py-2.5 text-[#4a3c31] transition hover:border-[#a36f45] hover:text-[#a36f45]">
                    Sign Up
                </a>
                @if (config('features.password_reset'))
                    <div class="mt-4">
                        <a href="{{ route('password.manual_reset') }}" class="text-xs text-[#8d7b68] underline-offset-4 hover:text-[#a36f45] hover:underline">
                            パスワードを忘れた方はこちら
                        </a>
                    </div>
                @endif
            </div>
        @endunless
    </div>
</section>
@endsection