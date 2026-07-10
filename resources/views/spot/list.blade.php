@extends('layouts.app')

@section('content')
<div class="bg-[#fbf5ec] py-12">
    <div class="fameal-shell">
        <div class="mb-8 flex flex-col gap-3">
            <p class="text-sm font-black uppercase tracking-[0.22em] text-[#a36f45]">Spots</p>
            <h1 class="text-3xl font-black text-[#3f342b] sm:text-4xl">
                {{ $filterTitle ?? 'All spots' }}
            </h1>
        </div>

        <div class="flex flex-col gap-8 md:flex-row">
            @include('components.sidebar')

            <main class="md:w-3/4">
                @if ($spots->count())
                    <div class="flex flex-col gap-5">
                        @foreach ($spots as $spot)
                            <x-spot-card :spot="$spot" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $spots->links() }}
                    </div>
                @else
                    <div class="rounded-lg border border-dashed border-[#d8c7b4] bg-white/70 p-10 text-center text-[#756758]">
                        スポットはまだ登録されていません。
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>
@endsection
