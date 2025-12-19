@extends('layout')

@section('content')

<h1>This is a About Page</h1>

<h5>welcome to about page</h5>

@foreach ($data as $key => $value)
    {{$key . ' = ' . $value}}
@endforeach
    
@endsection