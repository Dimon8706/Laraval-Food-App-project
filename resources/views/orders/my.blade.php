@extends('layout')

@section('content')
<h2>{{ __('site.orders.my_title') }}</h2>

@if($groupedOrders->isEmpty())
    <div class="card card-wide">
        <p>{{ __('site.orders.no_orders') }}</p>
        <a class="btn" href="{{ route('menu.index') }}">{{ __('site.orders.go_to_menu') }}</a>
    </div>
@else
    <div class="list-spacing">
        @foreach($groupedOrders as $batchId => $orders)
            @php
                $first = $orders->first();
                $created = optional($first?->created_at)->format('Y-m-d H:i');
                $total = $orders->sum('total_price');
                $status = strtoupper((string) ($first?->status ?? 'pending'));
            @endphp

            <div class="card card-wide">
                <h3>{{ $batchId }}</h3>
                <p class="muted">{{ __('site.orders.created') }}: {{ $created }}</p>
                <p><strong>{{ __('site.orders.status') }}: {{ $status }}</strong></p>

                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('site.orders.item') }}</th>
                                <th>{{ __('site.orders.qty') }}</th>
                                <th>{{ __('site.cart.price') }}</th>
                                <th>{{ __('site.cart.total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->food->name ?? __('site.orders.deleted_item') }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>{{ number_format((float) $order->unit_price, 2) }} KZT</td>
                                    <td>{{ number_format((float) $order->total_price, 2) }} KZT</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="text-right">
                    <strong>{{ __('site.orders.total_text') }}: {{ number_format((float) $total, 2) }} KZT</strong>
                </p>
            </div>
        @endforeach
    </div>
@endif
@endsection
