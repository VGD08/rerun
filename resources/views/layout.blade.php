<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css'])
</head>
<body>
{{--CONTENT--}}
@yield('content')
<nav>
    <ul>
        <li><a href="{{ url('/')}}">welcome</a></li>
        
        <li><a href="/users">users</a></li>
        <li><a href="/games">games</a></li>
        <li><a href="/games/create">create</a></li>
        
    </ul>
</nav>

@yield('user')
@yield('welkom')
@yield('game')
@yield('return')
@yield('return2')
@yield('form')
</body>
</html>