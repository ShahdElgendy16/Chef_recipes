<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
            width: 90%;
            margin: 30px auto;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            width:400px;
            background:  #0a0d30;
            padding: 20px;
            margin-left: 4px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
            transition: 0.4s;
        }
        .card:hover{
            box-shadow: 0px 8px 22px rgba(84, 83, 83, 0.3);
            scale: 1.05;
            background: #090d3a;
        }
        .card h3 {
            margin: 10px 0;
            color: #fff;
            display: flex;
            justify-content: center;
        }
        .card img{
            align-self: center;
        }
        .btn {
            margin-top: 20px;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-show {
            background: #111c63;
        }
        .btn-show:hover {
            background: #0c3a7a;
        }
        .btn-fav {
            background: #781206;
        }
        .btn-fav:hover {
            background: #c71400;
        }
        a.bg-warning:hover{
            background-color:#e0a800 !important;
        }
        .logo{
            text-align: center;
        }
        .logo img{
            max-width: 65%;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo"><img src="{{ asset('asset/OvenMix👨🏻_🍳🍛 (1).png') }}" alt="logo"></div>
        <div>
            @if(Auth::guard('admin')->check())
                <a href="{{ route('admin.backToAdmin') }}" class="bg-warning p-2 rounded"><i class="fa-solid fa-person-walking-arrow-right "></i> Back to Admin</a>
            @endif
            <a href="{{ route('user.logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <a href="{{ route('fav.index', ['user_id' => session('user_id')])}}"><i class="fa-solid fa-heart"></i> My Favourites</a>
        </div>
    </div>

    <div class="container">
        @foreach($recipes as $recipe)
            <div class="card">
                <h3>{{ $recipe->name }}</h3>
                <img src="{{ asset($recipe->image) }}" width="80" height="80" class="rounded-circle">
                <a href="{{ route('user.recipe.show', $recipe->id) }}" class="btn btn-show">View</a>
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
        @endforeach
    </div>
</body>
</html>