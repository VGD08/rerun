@extends('layout')


@section('title')
    Homepage
@endsection


@section('content')
    <h1>games</h1>
    
    
@endsection


@section('return2')
    <div class="back">
        <a href="{{ url('/games/create') }}">create new game </a>
    </div>
@endsection

@section('game')
<h1> test</h1>
    @foreach($spelletjes as $game)
        
        <li>
            <a href="{{ url('/games/' . $game->id . '/edit') }}">Bewerk</a>
        </li>
        <li> 
            <a href="{{url("/games") . "/" . $game->id}}">{{ $game->name }} - €{{ $game->price }}</a> 
        </li>

        <form action="{{url("/games/" . $game->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <input type="submit" value="Verwijder">
        </form>
   
    @endforeach

@endsection

