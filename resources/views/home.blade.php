@extends('layout')

@section('content')
    <h1>This is a Home Page</h1>

    {{-- {{ $data }}

    @foreach ($data as $key => $value)
        {{ $key . ' . ' . $value }}
        <br>
    @endforeach --}}
    @foreach ($data as $item)
        <div>
            <h3>I will show you the {{ $item->name }}</h3>
            <h4>This is above person email : {{ $item->email }}</h4>
        </div>
        <br>
    @endforeach


    <h5>welcome to home page</h5>
@endsection
