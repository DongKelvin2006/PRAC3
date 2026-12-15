<x-layouts.base>

    <style>
        .home-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin: 120px auto;
            width: 90%;
        }

        .home-card {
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

        .home-card:hover {
            transform: scale(1.05);
            background-color: #ffcc00;
            color: black;
        }
    </style>

    <div class="home-container">

        <a href="/matches" class="home-card">
            Matches
        </a>

        <a href="/teams" class="home-card">
            Teams
        </a>

        <a href="/topscores" class="home-card">
            Topscores
        </a>

    </div>

</x-layouts.base>
