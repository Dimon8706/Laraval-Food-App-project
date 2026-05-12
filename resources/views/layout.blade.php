<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('site.app_name') }}</title>

    <style>
        :root {
            --bg-soft: #fff8f3;
            --bg-accent: #ffe8d6;
            --brand-1: #ff7a18;
            --brand-2: #ffb347;
            --text-main: #1f2937;
            --text-soft: #6b7280;
            --ok: #166534;
            --ok-bg: #dcfce7;
            --error: #991b1b;
            --error-bg: #fee2e2;
            --card: #ffffff;
            --border: #e5e7eb;
            --shadow-soft: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        * {
            box-sizing: border-box;
        }

        html {
            font-size: clamp(15px, 1vw, 18px);
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--text-main);
            background: linear-gradient(120deg, var(--bg-soft), var(--bg-accent));
            min-height: 100vh;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .navbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 18px 24px;
            background: #fff;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-size: clamp(1.15rem, 2.2vw, 1.6rem);
            font-weight: 700;
            white-space: nowrap;
            flex: 0 0 auto;
        }

        .logo span {
            color: var(--brand-1);
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: flex-end;
            flex: 1 1 70%;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            font-size: 0.88rem;
            padding: 6px 10px;
            border-radius: 8px;
        }

        .nav-links a:hover {
            background: #f9fafb;
        }

        .nav-label {
            margin-left: 6px;
            font-size: 0.88rem;
        }

        .container {
            width: 94%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px 0;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(45deg, var(--brand-1), var(--brand-2));
            color: #fff;
            padding: 10px 15px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(255, 122, 24, 0.25);
        }

        .btn-small {
            padding: 6px 10px;
            font-size: 0.8rem;
        }

        .btn-danger {
            background: #ef4444;
        }

        .card {
            background: var(--card);
            padding: 16px;
            border-radius: 15px;
            width: calc(33.333% - 11px);
            min-width: 240px;
            max-width: 100%;
            box-shadow: var(--shadow-soft);
        }

        .card-wide {
            width: 100%;
            min-width: 0;
        }

        .menu {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
        }

        .food-card-media {
            width: 100%;
            max-width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .food-preview {
            width: 100%;
            max-width: 100%;
            max-height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        h1,
        h2,
        h3 {
            line-height: 1.2;
        }

        h2 {
            margin-top: 8px;
            margin-bottom: 16px;
            text-align: center;
            font-size: clamp(1.3rem, 2.8vw, 2rem);
        }

        .hero {
            text-align: center;
            margin-top: clamp(22px, 6vw, 50px);
        }

        .hero-title {
            margin: 0 0 8px;
            font-size: clamp(2rem, 5vw, 3.1rem);
        }

        .hero-subtitle {
            margin: 0;
            font-size: clamp(1.05rem, 2.4vw, 1.35rem);
        }

        .hero-description {
            max-width: 720px;
            margin: 0 auto 18px;
            font-size: clamp(0.96rem, 1.05vw, 1.08rem);
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        .feature-grid {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 34px;
            flex-wrap: wrap;
        }

        input,
        select,
        textarea {
            width: 100%;
            max-width: 100%;
            padding: 9px 10px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            font: inherit;
        }

        textarea {
            resize: vertical;
        }

        .qty-input {
            width: 88px;
            flex: 0 0 auto;
        }

        .inline-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .inline-form input,
        .inline-form select {
            width: auto;
        }

        .box {
            text-align: center;
            width: 100%;
            max-width: 440px;
            margin: clamp(28px, 7vw, 70px) auto 0;
        }

        .box form {
            display: grid;
            gap: 10px;
        }

        .panel {
            text-align: center;
            margin: 16px 0;
        }

        .panel-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .panel-actions p {
            width: 100%;
            margin: 0 0 4px;
        }

        .form-card {
            width: min(100%, 560px);
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .form-field {
            margin-bottom: 12px;
            text-align: left;
        }

        .form-field label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .flash {
            border-radius: 12px;
            padding: 10px 12px;
            margin: 10px 0;
            font-size: 0.92rem;
        }

        .flash-success {
            color: var(--ok);
            background: var(--ok-bg);
        }

        .flash-error {
            color: var(--error);
            background: var(--error-bg);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 12px;
            box-shadow: var(--shadow-soft);
            background: #fff;
        }

        .table {
            width: 100%;
            min-width: 640px;
            border-collapse: collapse;
            background: #fff;
        }

        .table th,
        .table td {
            padding: 10px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 0.9rem;
            vertical-align: top;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right;
        }

        .muted {
            color: var(--text-soft);
        }

        .badge {
            display: inline-block;
            border-radius: 99px;
            padding: 4px 9px;
            font-size: 0.76rem;
            background: #f3f4f6;
            margin: 2px;
        }

        .list-spacing {
            display: grid;
            gap: 14px;
        }

        @media (max-width: 950px) {
            .card {
                width: calc(50% - 8px);
                min-width: 230px;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 12px;
            }

            .nav-links {
                justify-content: flex-start;
                flex: 1 1 100%;
            }

            .container {
                width: 92%;
                padding: 12px 0;
            }

            .card {
                width: 100%;
                min-width: 0;
            }

            .table {
                min-width: 560px;
            }
        }

        @media (max-width: 480px) {
            .btn {
                width: 100%;
                text-align: center;
            }

            .hero-actions .btn {
                width: auto;
            }

            .inline-form {
                justify-content: flex-start;
            }

            .inline-form .btn {
                width: auto;
            }
        }
    </style>
</head>
<body>
@php
    app()->setLocale(session('locale', config('app.locale')));
    $cartCount = collect(session('cart', []))->sum(fn ($item) => (int) ($item['quantity'] ?? 0));
@endphp

<div class="navbar">
    <div class="logo">{{ __('site.app_name') }}</div>

    <div class="nav-links">
        <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>

        @auth
            <a href="{{ route('menu.index') }}">{{ __('site.menu.title') }}</a>

            @can('create order')
                <a href="{{ route('cart.index') }}">{{ __('site.menu.open_cart') }} ({{ $cartCount }})</a>
            @endcan

            <a href="{{ route('orders.my') }}">{{ __('site.home.my_orders') }}</a>
            <a href="{{ route('profile.show') }}">Profile</a>

            @can('view orders')
                <a href="{{ route('orders.index') }}">{{ __('site.orders.all_title') }}</a>
            @endcan

            @can('manage users')
                <a href="{{ route('roles.index') }}">{{ __('site.roles.title') }}</a>
            @endcan

            <a href="{{ route('logout') }}">{{ __('site.nav.logout') }}</a>
        @endauth

        @guest
            <a href="{{ route('login') }}">{{ __('site.nav.login') }}</a>
            <a href="{{ route('register') }}">{{ __('site.nav.register') }}</a>
        @endguest

        <span class="muted nav-label">{{ __('site.nav.language') }}:</span>
        <a href="{{ route('lang.change', 'en') }}">{{ __('site.nav.english') }}</a>
        <a href="{{ route('lang.change', 'ru') }}">{{ __('site.nav.russian') }}</a>
        <a href="{{ route('lang.change', 'kk') }}">{{ __('site.nav.kazakh') }}</a>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="flash flash-error">{{ $errors->first() }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>
