@extends('layout')

<h1>game bewerken</h1>
<a href="{{url("/games") }}">ga terug</a>


@section('form')
    <div class="style">
        <form action="{{url('/games/' . $game->id)}}" method="POST">
            @csrf
            @method('put')

            <label for="title">title game</label>
            <input type="text" name="name" id="name" value="{{old ("name", $game->name)}}" >

            <label for="price">price game</label>
            <input type="number" name="price" id="price" value="{{old ("price", $game->price)}}" >

            <input type="submit" value="Submit">
        </form>
    </div>
@endsection