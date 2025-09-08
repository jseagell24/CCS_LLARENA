@extends ('layouts.app')

@section ('title', 'Contact Page')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="{{url('CSS/contact.css')}}">
</head>
<body>
    <header>
        <nav>
            <ul class="navbar">
                <li><a href="/home">Home</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
    </header>



    <div class="contact">
        <img src="{{ asset('images/contact.png') }}" alt="contact">
    </div>



    <div class="contact-form">
        <h2>CONTACT US</h2>
        <p>(054) 288-4421 to 4423 local 144</p>
        <form>
            <input type="text" class="field" placeholder="Name">
            <input type="email" class="field" placeholder="Email">
            <textarea class="field" placeholder="Message"></textarea>
            <button type="submit" class="btn">Send</button>
        </form>
    </div>

@endsection


