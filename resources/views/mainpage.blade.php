<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voetbal.NL</title>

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
        }

        .profile {
            font-size: 18px;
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
            background-color: #ffcc00;
            color: black;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>Competities</h1>
        <div class="profile">Profiel</div>
    </div>

    <div class="container">

        <a href="/matches" class="card">
            Matches
        </a>

        <a href="/teams" class="card">
            Teams
        </a>

        <a href="/topscores" class="card">
            Topscores
        </a>

    </div>

</body>
</html>
