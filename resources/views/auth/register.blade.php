@extends('layout')

@section('content')
<div class="box">
    <h2>{{ __('site.auth.register_title') }}</h2>

    <form method="POST" action="{{ route('auth.register') }}">
        @csrf
        <input name="name" placeholder="{{ __('site.auth.name') }}" required>
        <input name="email" placeholder="{{ __('site.auth.email') }}" required>
        <input type="password" name="password" placeholder="{{ __('site.auth.password') }}" required>
        <button class="btn" type="submit">{{ __('site.auth.create_account') }}</button>
    </form>
</div>
@endsection
