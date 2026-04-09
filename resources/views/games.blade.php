@extends('layout')


@section('title')
    Homepage
@endsection


@section('content')
    <h1>games</h1>
    
    
@endsection


@section('return2')
    <div class="back">
        <a href="{{ url('/create') }}">create new game </a>
    </div>
@endsection

@section('game')
    @foreach($spelletjes as $game)
        <li> <a href="{{url("/games") . "/" . $game->id}}">{{ $game->name }}</a> </li>
   
    @endforeach

@endsection

