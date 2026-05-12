@extends('layout')

@section('content')
<h2>{{ __('site.foods.edit_product') }}</h2>
@include('foods._form', ['food' => $food])
@endsection
