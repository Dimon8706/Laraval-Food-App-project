@extends('layout')

@section('content')
@php
    $imagePath = $food->image_path;
    $imageUrl = $imagePath
        ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://']) ? $imagePath : asset($imagePath))
        : 'https://placehold.co/900x520/e5e7eb/111827?text=No+Image';
@endphp

<h2>Food Details</h2>

<div class="card card-wide">
    <img src="{{ $imageUrl }}" alt="{{ $food->name }}" class="food-card-media">

    <h3>{{ $food->name }}</h3>
    <p>{{ $food->description }}</p>

    @if($food->calories)
        <p class="muted">{{ $food->calories }} kcal</p>
    @endif

    <p><strong>{{ number_format((float) $food->price, 2) }} KZT</strong></p>

    <div class="panel-actions">
        <a class="btn" href="{{ route('menu.index') }}">{{ __('site.cart.back_to_menu') }}</a>

        @can('create order')
            <form method="POST" action="{{ route('cart.add', $food->id) }}" class="inline-form">
                @csrf
                <input class="qty-input" type="number" name="quantity" min="1" value="1">
                <button class="btn btn-small" type="submit">{{ __('site.menu.add') }}</button>
            </form>
        @endcan
    </div>
</div>
@endsection
