@extends('layout')


@section('title')
    Homepage
@endsection


@section('content')
    <h1>Maak een nieuw spel aan</h1>
@endsection



@section('return')

    <div class="back">  
        <a href="{{ url('/games') }}">Ga terug.</a>
    </div>
    

@endsection

@section('form')
    <div class="style">
        <form action="{{url("/games")}}" method="POST">
            @csrf
            <label for="title">title game</label>
            <input type="text">

            <label for="price">price game</label>
            <input type="text">

            <input type="submit" value="Submit">
        </form>
    </div>
@endsection