<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competities</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        h1 {
            color: blue;
        }

        .navbar {
            background-color: #003366;
            color: white;
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
        }

        .navbar h1 {
            font-size: 28px;
            color: white;
        }

        .profile {
            font-size: 18px;
            position: relative;
        }

        .container {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 120px;
        }

        .card {
            width: 250px;
            height: 250px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            color: #003366;
            font-size: 32px;
            font-weight: bold;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
            background-color: #001428;
            color: white;
        }

        .profile a,
        .profile button {
            background-color: #001428;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .profile a:hover,
        .profile button:hover {
            background-color: white;
            color: #003366;
        }

        .profile input {
            display: none;
        }

        .profile label {
            color: white;
            cursor: pointer;
            padding: 10px;
            font-size: 18px;
        }

        .profile label:hover {
            color: #ffcc00;
        }

        .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 40px;
            background-color: white;
            min-width: 180px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            border-radius: 8px;
            overflow: hidden;
            z-index: 10;
        }

        .profile input:checked ~ .dropdown {
            display: block;
        }

        .dropdown a {
            display: block;
            padding: 12px;
            background-color: white;
            color: #003366;
            text-decoration: none;
            font-size: 16px;
        }

        .dropdown a:hover {
            background-color: #ffcc00;
            color: #003366;
        }

        .dropdown button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 0;
            background-color: white;
            color: #003366;
            cursor: pointer;
            font-size: 16px;
            text-align: left;
        }

        .dropdown button:hover {
            background-color: #ffcc00;
            color: #003366;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h1>Competities</h1>

        <div class="profile">

            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endguest

            @auth
                <input type="checkbox" id="profile-dropdown">

                <label for="profile-dropdown">
                    {{ Auth::user()->name }} ▼
                </label>

                <div class="dropdown">

                    <a href="/">Home</a>

                    @if(Auth::user()->admin)
                        <a href="/admin">Admin Dashboard</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>

                </div>
            @endauth

        </div>
    </div>

    {{ $slot }}

</body>
</html>
