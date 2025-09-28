<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Playwrite+AU+QLD:wght@100..400&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: rgb(1, 7, 18);
            color: white;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #090d3a;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }
        .container {
            width: 60%;
            margin: 50px auto;
            background: linear-gradient(90deg,#1a2071,#070c27);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        p{
            background: rgb(204, 203, 203);
            padding: 8px;
            color: #1e223c;
            font-size: 15px;
            border-radius: 12px;
            padding: 30px;
        }
        .lay{
            display: flex;
            justify-content: center;
        }
        img{
            border-radius: 50%;
        }
        .lay_B{
            text-align: center;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            margin-right: 20px;
            padding: 8px 15px;
            width:10%;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .btn-back {
            background: #0f086f;
        }
        .btn-back:hover {
            background: #182080;
        }
        .btn-fav {
            background: #e74c3c;
        }
        .btn-fav:hover {
            background: #c0392b;
        }
        .logo{
            text-align: center;
        }
        .logo img{
            max-width: 65%;
        }
        h4{
            margin-left: 15%;
            font-size: 25px;
            font-family: "Playwrite AU QLD", cursive;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo"><img src="{{ asset('asset/OvenMix👨🏻_🍳🍛 (1).png') }}" alt=""></div>
        <div>
            <a href="{{ route('user.home') }}">🏠 Home</a>
            <a href="{{ route('user.logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </div>
        <h4>Publisher : {{ $recipe->admin->name }}</h4>
    <div class="container">
        <h1>{{ $recipe->name }}</h1>
        <div class="lay"><img src="{{ asset($recipe->image) }}" width="80" height="80" class="rounded-circle"></div>
        <p>{{ $recipe->ingredients }}</p>
        <p>{{ $recipe->steps }}</p>
        <div class="lay_B">
                    <a href="{{ route('user.home') }}" class="btn btn-back">⬅ Back</a>
    <form action="{{ route('favourites.toggle', $recipe->id) }}" method="POST" style="display:inline;">
            @csrf
            @php
                $isFavourite = \App\Models\Favourite::where('user_id', session('user_id'))->where('recipe_id', $recipe->id)->exists();
            @endphp
        <button type="submit" style="background:none; border:none; cursor:pointer; font-size:24px;">
            @if($isFavourite)
                <i class="fa-solid fa-heart" style="color:red;"></i>
            @else
            <i class="fa-regular fa-heart" style="color:gray;"></i>
            @endif
        </button>
    </form>
        </div>
    </div>
</body>
</html>
