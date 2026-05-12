@extends('layout')

@section('content')
<h2>My Profile</h2>

<div class="card card-wide">
    <p><strong>{{ __('site.auth.name') }}:</strong> {{ $user->name }}</p>
    <p><strong>{{ __('site.auth.email') }}:</strong> {{ $user->email }}</p>
    <p>
        <strong>Roles:</strong>
        {{ $user->getRoleNames()->join(', ') ?: 'No roles' }}
    </p>
    <p class="muted">
        <strong>Registered at:</strong>
        {{ optional($user->created_at)->format('Y-m-d H:i') ?? '-' }}
    </p>
</div>

<div class="panel">
    <a class="btn" href="{{ route('menu.index') }}">{{ __('site.cart.back_to_menu') }}</a>
</div>
@endsection
