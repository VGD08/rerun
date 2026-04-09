@extends('layout')


@section('title')
    Homepage
@endsection


@section('content')
    <h1>users</h1>
    
@endsection

@section('user')

     <span class="username">{{ $username }}</span>
@endsection
