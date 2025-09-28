<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Role</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(#2c2c54,#25254d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .choose {
            color: white;
            background: linear-gradient(90deg,#1a2071,#070c27);
            padding: 40px;
            border-radius: 12px;
            width: 400px;
            text-align: center;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.2);
        }
        .choose h2 {
            margin-bottom: 25px;
            color: white;
            font-size: 24px;
        }
        .role {
            display: block;
            margin: 15px 0;
            padding: 15px;
            background: linear-gradient(90deg,#4f0471,#561b71);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
            transition: 0.3s;
        }
        .role:hover {
            background: #474ca9;
        }
    </style>
</head>
<body>
    <div class="choose">
        <h2><i class="fa-solid fa-users"></i> Choose your role</h2>
        <a href="{{ route('user.login') }}" class="role">
            <i class="fa-solid fa-user"></i> User
        </a>
        <a href="{{ route('admin.login') }}" class="role">
            <i class="fa-solid fa-user-shield"></i> Admin
        </a>
    </div>
</body>
</html>