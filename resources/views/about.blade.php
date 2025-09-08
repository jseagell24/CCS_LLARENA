@extends ('layouts.app')

@section ('title', 'About Page')

@section ('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="{{url('CSS/about.css')}}">
</head>
<body>
    <header>
        <nav>
            <ul class="navbar">
                <li><a href="/home">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="/contact">Contact</a></li>
            </ul>
        </nav>
    </header>


    <div class="about">
        <img src="{{ asset('images/about.png') }}" alt="about">
    </div>

@endsection
