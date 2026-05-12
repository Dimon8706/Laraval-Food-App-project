@extends('layout')

@section('content')
<h2>{{ __('site.orders.all_title') }}</h2>

@if($orders->isEmpty())
    <div class="card card-wide">
        <p>{{ __('site.orders.no_orders_found') }}</p>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('site.orders.id') }}</th>
                    <th>{{ __('site.orders.batch') }}</th>
                    <th>{{ __('site.orders.user') }}</th>
                    <th>{{ __('site.orders.item') }}</th>
                    <th>{{ __('site.orders.qty') }}</th>
                    <th>{{ __('site.orders.sum') }}</th>
                    <th>{{ __('site.orders.status') }}</th>
                    @can('update order status')
                        <th>{{ __('site.orders.update') }}</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->batch_id ?? '-' }}</td>
                        <td>{{ $order->user->email ?? __('site.orders.unknown_user') }}</td>
                        <td>{{ $order->food->name ?? __('site.orders.deleted_item') }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ number_format((float) $order->total_price, 2) }} KZT</td>
                        <td>{{ strtoupper($order->status) }}</td>
                        @can('update order status')
                            <td>
                                <form method="POST" action="{{ route('orders.status', $order->id) }}" class="inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>
                                                {{ strtoupper($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-small" type="submit">{{ __('site.orders.save') }}</button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="panel">
        {{ $orders->links() }}
    </div>
@endif
@endsection
