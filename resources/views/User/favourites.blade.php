<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favourites</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: rgb(1, 7, 18);
            color: white;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #090d3a;
            padding: 15px;
            display: flex;
            justify-content:
            space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }
        .container {
            width: 80%;
            margin: 30px auto;
        }
        .card {
            background: linear-gradient(90deg,#1a2071,#070c27);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
        }
        .btn-remove {
            background: #e74c3c;
            color:white;
            padding: 8px 15px;
            border-radius:6px;
            text-decoration:none;
        }
        .btn-remove:hover {
            background:#c0392b;
        }
        .logo{
            text-align: center;
        }
        .logo img{
            max-width: 65%;
        }
        div h2{
            text-align: center;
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
<div><h2>My Favourites 🤍</h2></div>
    <div class="container">
        @foreach($favourites as $fav)
            <div class="card">
                <h3>{{ $fav->recipe->name }}</h3>
                <form action="{{ route('favourites.toggle', $fav->recipe->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @php
                        $isFavourite = \App\Models\Favourite::where('user_id', session('user_id'))->where('recipe_id', $fav->recipe->id)->exists();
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
        @endforeach
    </div>
</body>
</html>