<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kaosar</title>
</head>
<body>
    <h1>Kaosar Made this</h1>

    <nav>
        <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/signup') }}">Sign Up</a></li>
        </ul>
    </nav>

    <h2>Signup List</h2>

    @if($signups->isEmpty())
        <p>No signups yet.</p>
    @else
        <ul>
            @foreach($signups as $signup)
                <li>
                    <strong>Name:</strong> {{ $signup->name }}<br>
                    <strong>Email:</strong> {{ $signup->email }}<br>
                    @if($signup->image)
                        <img src="{{ asset('storage/' . $signup->image) }}" alt="{{ $signup->name }}" width="100">
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>