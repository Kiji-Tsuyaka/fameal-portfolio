@extends('layouts.app')

@section('content')
@php
    $heroImages = collect(['top_image_1.jpg', 'top_image_2.jpg', 'top_image_3.jpg', 'top_image_4.jpg'])
        ->map(fn ($filename) => asset("img/{$filename}"))
        ->values();

    $spotItems = collect($spots)->map(function ($spot) {
        $imageUrl = null;
        if ($spot->main_image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($spot->main_image_path)) {
            $imageUrl = asset('storage/' . $spot->main_image_path);
        }

        return [
            'id' => $spot->id,
            'name' => $spot->name,
            'address' => $spot->address,
            'imageUrl' => $imageUrl,
            'detailUrl' => route('spot.show', ['id' => $spot->id]),
            'genre' => optional($spot->genre)->name,
            'menuItems' => collect($spot->menu_items ?? [])->values()->all(),
            'availableTimes' => collect($spot->available_times ?? [])->values()->all(),
            'tags' => $spot->tags->pluck('name')->values()->all(),
            'rating' => $spot->reviews->count() ? round((float) $spot->reviews->avg('rating'), 1) : null,
            'reviewCount' => $spot->reviews->count(),
            'favoritesCount' => $spot->favorites_count ?? $spot->favorites->count(),
        ];
    })->values();

    $homePageProps = [
        'spots' => $spotItems,
        'heroImages' => $heroImages,
        'routes' => [
            'search' => route('spot.search'),
            'all' => route('spot.list'),
            'popular' => route('spot.favorite_ranking'),
            'create' => route('spot.create'),
        ],
        'quickLinks' => [
            [
                'label' => 'ベビーカーOK',
                'href' => route('spot.service', ['category' => 'ベビーカー入店OK']),
                'note' => '入口や席まわりに余裕があるお店を探せます。',
            ],
            [
                'label' => 'キッズメニュー',
                'href' => route('spot.service', ['category' => 'キッズメニュー']),
                'note' => '子どもが食べやすいメニューのあるお店へ。',
            ],
            [
                'label' => 'ランチ',
                'href' => route('spot.list_by_time', ['time' => 'ランチ']),
                'note' => 'お昼のお出かけに使いやすいスポットを表示。',
            ],
            [
                'label' => '関東エリア',
                'href' => route('spot.area', ['area' => '関東']),
                'note' => '東京・神奈川・埼玉・千葉などから探せます。',
            ],
        ],
    ];
@endphp

<div id="fameal-home-root" data-props='@json($homePageProps)'></div>

<noscript>
    <div class="mx-auto max-w-7xl px-5 py-12">
        <h1 class="text-3xl font-bold text-[#3f342b]">子どもと一緒の外食を、もっと気軽に。</h1>
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($spots as $spot)
                <x-spot-card :spot="$spot" />
            @endforeach
        </div>
    </div>
</noscript>
@endsection
