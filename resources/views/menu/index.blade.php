@extends('layout')

@section('content')
<h2>{{ __('site.menu.title') }}</h2>

<div class="panel">
    @role('admin') <span class="badge">{{ __('site.menu.admin') }}</span> @endrole
    @role('manager') <span class="badge">{{ __('site.menu.manager') }}</span> @endrole
    @role('courier') <span class="badge">{{ __('site.menu.courier') }}</span> @endrole
    @role('user') <span class="badge">{{ __('site.menu.user') }}</span> @endrole
</div>

<div class="panel panel-actions">
    @can('create order')
        <a class="btn" href="{{ route('cart.index') }}">{{ __('site.menu.open_cart') }}</a>
    @endcan

    <a class="btn" href="{{ route('orders.my') }}">{{ __('site.home.my_orders') }}</a>

    @can('view orders')
        <a class="btn" href="{{ route('orders.index') }}">{{ __('site.orders.all_title') }}</a>
    @endcan

    @can('manage menu')
        <a class="btn" href="{{ route('foods.create') }}">{{ __('site.menu.add_product') }}</a>
    @endcan

    @can('manage users')
        <a class="btn" href="{{ route('roles.index') }}">{{ __('site.menu.view_roles') }}</a>
    @endcan
</div>

<div class="menu">
    @forelse($foods as $food)
        <div class="card">
            @php
                $imagePath = $food->image_path;
                $imageUrl = $imagePath
                    ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://']) ? $imagePath : asset($imagePath))
                    : 'https://placehold.co/640x420/e5e7eb/111827?text=No+Image';
            @endphp

            <img
                src="{{ $imageUrl }}"
                alt="{{ $food->name }}"
                class="food-card-media"
            >

            <h3>{{ $food->name }}</h3>
            <p>{{ $food->description }}</p>
            <p>
                <a href="{{ route('foods.show', $food->id) }}">Details</a>
            </p>

            @if($food->calories)
                <p class="muted">{{ $food->calories }} kcal</p>
            @endif

            <p><strong>{{ number_format((float) $food->price, 2) }} KZT</strong></p>

            @can('create order')
                <form method="POST" action="{{ route('cart.add', $food->id) }}" class="inline-form">
                    @csrf
                    <input class="qty-input" type="number" name="quantity" min="1" value="1">
                    <button class="btn btn-small" type="submit">{{ __('site.menu.add') }}</button>
                </form>
            @endcan

            @can('manage menu')
                <p>
                    <a href="{{ route('foods.edit', $food->id) }}">{{ __('site.menu.edit') }}</a>
                </p>
            @endcan
        </div>
    @empty
        <p class="muted">{{ __('site.menu.empty') }}</p>
    @endforelse
</div>
@endsection
