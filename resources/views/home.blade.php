@extends('layout')

@section('nav')
@endsection

@section('content')
<div class="hero">
    <h1 class="hero-title">{{ __('site.home.welcome') }}</h1>
    <p class="hero-subtitle">{{ __('site.home.subtitle') }}</p>
    <p class="muted hero-description">
        {{ __('site.home.description') }}
    </p>

    <div class="hero-actions">
        @auth
            <a href="{{ route('menu.index') }}" class="btn">{{ __('site.home.open_menu') }}</a>
            <a href="{{ route('orders.my') }}" class="btn">{{ __('site.home.my_orders') }}</a>
        @else
            <a href="{{ route('login') }}" class="btn">{{ __('site.home.login') }}</a>
            <a href="{{ route('register') }}" class="btn">{{ __('site.home.register') }}</a>
        @endauth
    </div>
</div>

<div class="feature-grid">
    <div class="card">
        <h3>{{ __('site.home.fresh_food') }}</h3>
        <p class="muted">{{ __('site.home.fresh_description') }}</p>
    </div>
    <div class="card">
        <h3>{{ __('site.home.fast_delivery') }}</h3>
        <p class="muted">{{ __('site.home.fast_description') }}</p>
    </div>
    <div class="card">
        <h3>{{ __('site.home.easy_order') }}</h3>
        <p class="muted">{{ __('site.home.easy_description') }}</p>
    </div>
</div>
@endsection
