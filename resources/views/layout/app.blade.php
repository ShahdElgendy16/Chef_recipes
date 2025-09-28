<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>OvenMix</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Dancing+Script:wght@400..700&family=Playwrite+AU+QLD:wght@100..400&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body{
            padding: 0%;
            margin: 0%;
            box-sizing: border-box;
            background: linear-gradient(#1B1B35,#25254d);
        }
        .contain{
            display: grid;
            grid-template-columns: 20% 1fr;
            transition: grid-template-columns 0.3s ease;
        }
        nav{
            background: linear-gradient(90deg,#1a2071,#070c27);
            color: white;
            padding: 30px;
            border-radius: 12px;
            height: auto;
            min-height: 100vh;
            text-align: center;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.7s ease;
            transform: translateX(0);
        }


        ul{
            list-style: none;
            padding: 0%;
            margin: 0%;
        }
        li{
            padding: 12px 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            font-size: 18px;
            transition: 0.3s;
        }
        li a{
            text-decoration: none;
            color: white;
            font-size: 18px;
        }
        li button{
            background: none;
            color: inherit;
            font: inherit;
            outline: none;
            border: none;
        }
        li:hover, li a:hover{
            color: #a5b4fc;
        }
        .divider{
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            margin: 10px 0;
        }
        li i {
            background: #a78bfa;
            color: white;
            font-size: 16px;
            padding: 10px;
            border-radius: 50%;
            margin-right: 10px;
            transition: 0.3s;
        }
        .w {
            background: #d70202;
            width: 20px;
            height: 20px;
            font-size: 18px;
            border: 2px bold;
            border-radius: 50px;
            margin: 5px;
            padding: 2px;
            text-align: center;
            transition: 0.3s;
        }
        .w i{
            color: rgb(255, 255, 255);
        }
        .w:hover{
            background-color: #680909
        }
        .p{
            background-color: rgb(6, 82, 158);
            width: 25px;
            height: 20px;
            font-size: 18px;
            border: 2px bold;
            border-radius: 5px;
            margin: 20px;
            padding: 2px;
            text-align: center;
            transition: 0.3s;

        }
        .p:hover{
            background-color: #2993e4
        }
        .hide{
            transform: translateX(-110%);
        }
        .hidden{
            display: none !important;
        }
        .underline {
            background: linear-gradient(90deg, #51379c, #8d5cd7);
            border-radius: 20px;
            width:60%;
            height: 40px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        li:hover i {
            background: #5d43b1;
        }
        li h3{

        }
        .logo{
            text-align: center;
        }
        .logo img{
            max-width: 75%;
            border-radius: 10px;
        }
        .logo-divider{
            height: 1px;
            width: 80%;
            margin: 10px auto 20px;
            border-radius: 10px;
            background: linear-gradient(90deg, #cec9de, #818cf8, #cec9de);
            box-shadow: 0 0 8px rgba(167, 139, 250, 0.7);
        }
        main{
            border-radius: 12px;
            padding: 10px;
            background: linear-gradient(2360deg, #09053c,#0e0e0e,#101050);
        }
        .contain.hide-sidebar{
            grid-template-columns: 1fr;
        }
        .contain.hide-sidebar nav{
            display: none;
        }
        .contain.hide-sidebar main{
            height: 90vh;
            margin: 0px;
        }
        .s{
            margin: 10px;
            display: flex;
        }
        .s input {
            padding: 10px 15px;
            border-radius: 25px 0 0 25px;
            border: none;
            outline: none;
            background: #fff;
            color: #333;
            font-size: 15px;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
            transition: 0.3s ease;
            margin: 0%;
        }

        .s input:focus {
            box-shadow: 0 0 8px #6c63ff;
        }

        .s button {
            padding:10px 15px;
            border: none;
            border-radius: 0 25px 25px 0;
            cursor: pointer;
            background: linear-gradient(90deg, #a78bfa, #8364e0);

            color: white;
            font-weight: bold;
            transition: 0.3s;
            margin: 0%;
        }

        .s button:hover {
            background:rgb(112, 31, 225);
        }
    .q{
        width:165px;
    }
    .home{
        color: #fff;
        width: 80%;
        margin: auto;
    }
    table{
        width: 80%;
        text-align: center;
        margin: 50px 0;
        background: linear-gradient(90deg,#14195e,#1d2c7c);
        border-radius: 20px;
    }
    table th{
        text-transform: uppercase;
    }
    thead tr{
        border-bottom: 0.5px solid rgba(255, 255, 255, 0.371);
    }
    th,td{
        padding: 10px;
    }
    .update, .delete, .view {
        display: inline-block;
        width: auto;
        min-width: 120px;
        padding: 10px 20px;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        background: linear-gradient(90deg, #a78bfa, #8364e0);
        color: white;
        text-decoration: none;
        transition: 0.5s;
    }

    .view:hover {
        background: #7baada;
    }
    .update:hover {
        background: #3857ab;
    }

    .delete:hover {
        background: #f50a0a;
    }
    .recipe-card {
        background: linear-gradient(90deg,#14195e,#1d2c7c);
        padding: 20px;
        border-radius: 20px;
        color: #fff;
        margin: 30px auto;
        width: 70%;
        box-shadow: 0 0 15px rgba(0,0,0,0.5);
    }
    .recipe-card h2 {
        margin-bottom: 20px;
        text-align: center;
    }
.recipe-form .form-group {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}
.recipe-form label {
    margin-bottom: 5px;
    font-weight: bold;
    color: #a5b4fc;
}
.recipe-form input,
.recipe-form textarea {
    padding: 10px;
    border-radius: 10px;
    border: none;
    outline: none;
}
.form-actions {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    gap: 15px;
}
.recipe-card h2 {
    margin-bottom: 10px;
    font-weight: bold;
    color: white;
    text-align: center;
}
.card_img{
    display: flex;
    justify-content: center;
}
.card_img img{
    width:200px;
    height:200px;
    border-radius: 50%;
}
.recipe-card h4 {
    margin: 10px;
    font-weight: bold;
}
.recipe-card .hp {
    margin: 10px;
    background: rgb(204, 203, 203);
    padding: 10px;
    border-radius: 10px;

}
.card-actions {
    margin-top: 10px;
    display: flex;
    justify-content: space-around;
    gap: 3px;
}
</style>
</head>
<body>

    <div class="contain">
        <i  class="fa-solid fa-bars p hidden"></i>
    <nav>
        <i class="fa-solid fa-xmark w"></i>
        <div class="logo"><img src="{{ asset('asset/OvenMix👨🏻_🍳🍛 (1).png') }}" alt=""></div>
        <div class="logo-divider"></div>
        <ul>
            <li><a href="{{ route('admin.recipes.index') }}"><i class="fa-solid fa-house"></i>Dashboard</a></li>
            <li><a href="{{ route('admin.allFavourites') }}"><i class="fa-solid fa-heart"></i>Favourites</a></li>
            <li><a href="{{ route('admin.seeAsUser', ['id' => Auth::guard('admin')->id()]) }}"><i class="fa-solid fa-users"></i>See as Users</a></li>
        </ul>
        <div class="divider"></div>
        <h3 class="underline"><i class="fa-solid fa-gears"></i> Settings</h3>
        <ul>
            <li>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                </form>
            </li>
        </ul>
    </nav>
    <main>
        @yield('content')
    </main>
    </div>
    <script>
        let iconOpen= document.getElementsByClassName('p')[0];
        let iconclose= document.getElementsByClassName('w')[0];
        let container = document.getElementsByClassName('contain')[0];
        iconclose.onclick=function(){
            container.classList.add('hide-sidebar');
            iconclose.classList.add('hidden');
            iconOpen.classList.remove('hidden');
        }
        iconOpen.onclick=function(){
            container.classList.remove('hide-sidebar');
            iconOpen.classList.add('hidden');
            iconclose.classList.remove('hidden');
        }
    </script>
</body>
</html>
