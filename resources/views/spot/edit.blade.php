@extends('layouts.app')

@section('content')
    @include('spot.form', [
        'mode' => 'edit',
        'input' => [
            'name' => $spot->name,
            'address' => $spot->address,
            'tel' => $spot->tel,
            'access' => $spot->access,
            'open_hours' => $spot->open_hours,
            'holidays' => $spot->holidays,
            'parking' => $spot->parking,
            'website' => $spot->website,
            'instagram' => $spot->instagram,
            'latitude' => $spot->latitude,
            'longitude' => $spot->longitude,
            'genre_id' => $spot->genre_id,
            'available_times' => $spot->available_times,
            'payment_methods' => $spot->payment_methods,
            'tags' => $spot->tags->pluck('name')->toArray(),
            'menu_items' => $spot->menu_items ?? [],
        ],
        'genres' => $genres,
        'spot' => $spot,
    ])
@endsection