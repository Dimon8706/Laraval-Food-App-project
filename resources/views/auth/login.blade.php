@extends('layout')

@section('content')
<div class="box">
    <h2>{{ __('site.auth.login_title') }}</h2>

    <form method="POST" action="{{ route('auth.login') }}">
        @csrf
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="{{ __('site.auth.email') }}"
            autocomplete="username"
            required
        >
        <input
            type="password"
            name="password"
            placeholder="{{ __('site.auth.password') }}"
            autocomplete="current-password"
            required
        >
        <button class="btn" type="submit">{{ __('site.auth.sign_in') }}</button>
    </form>
</div>
@endsection
