@extends('layouts.app')

@section('content')
    <div>Hello, {{ Auth::guard('customer')->user()->customer_name }}!</div>
@endsection