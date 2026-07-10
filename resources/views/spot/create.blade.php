@extends('layouts.app')

@section('content')
    @include('spot.form', [
        'mode' => 'create',
        'input' => [],
        'genres' => $genres,
        'spot' => new \App\Models\Spot, // ダミーでもOK
    ])
@endsection
