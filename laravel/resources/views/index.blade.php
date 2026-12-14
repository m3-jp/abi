@extends('layout')

@section('content')
    @include('hello')
    <p><a href="{{ $rootUrl }}about/">Read about Abi</a></p>
@endsection
