@extends('layout')

@section('content')
<h2>{{ __('site.foods.add_product') }}</h2>
@include('foods._form')
@endsection
