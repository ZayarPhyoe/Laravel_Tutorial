@extends('layout')

@section('content')

<h1>This is a Contact Page</h1>

<h5>welcome to the contact page</h5>

@foreach ($data as $key => $value)
{{$key . ' = ' . $value}}    
@endforeach

@endsection