@extends('layout')

@section('content')
<h2>{{ __('site.cart.title') }}</h2>

@if(empty($items))
    <div class="card card-wide">
        <p>{{ __('site.cart.empty') }}</p>
        <a class="btn" href="{{ route('menu.index') }}">{{ __('site.cart.back_to_menu') }}</a>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('site.cart.item') }}</th>
                    <th>{{ __('site.cart.price') }}</th>
                    <th>{{ __('site.cart.quantity') }}</th>
                    <th>{{ __('site.cart.total') }}</th>
                    <th>{{ __('site.cart.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format((float) $item['price'], 2) }} KZT</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $item['id']) }}" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <input class="qty-input" type="number" name="quantity" min="0" value="{{ $item['quantity'] }}">
                                <button class="btn btn-small" type="submit">{{ __('site.cart.update') }}</button>
                            </form>
                        </td>
                        <td>{{ number_format((float) $item['line_total'], 2) }} KZT</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-small btn-danger" type="submit">{{ __('site.cart.remove') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="panel panel-actions">
        <p><strong>{{ __('site.cart.grand_total') }}: {{ number_format((float) $total, 2) }} KZT</strong></p>

        <form method="POST" action="{{ route('cart.checkout') }}">
            @csrf
            <button class="btn" type="submit">{{ __('site.cart.checkout') }}</button>
        </form>

        <form method="POST" action="{{ route('cart.clear') }}">
            @csrf
            <button class="btn btn-danger" type="submit">{{ __('site.cart.clear_cart') }}</button>
        </form>
    </div>
@endif
@endsection
