<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teams</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .navbar h1 {
            font-size: 28px;
        }

        .profile {
            font-size: 18px;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .create-team {
            margin-bottom: 25px;
        }

        .create-btn {
            display: inline-block;
            background-color: #ffcc00;
            color: black;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        .create-btn:hover {
            background-color: #e6b800;
        }

        .table-header {
            display: grid;
            grid-template-columns: 2fr 1fr;
            background-color: #003366;
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .team-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            background-color: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .team-row:hover {
            transform: translateY(-3px);
        }

        .team-name {
            font-size: 18px;
            font-weight: 500;
        }

        .view-btn {
            justify-self: center;
            text-decoration: none;
            background-color: #003366;
            color: white;
            padding: 10px 25px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .view-btn:hover {
            background-color: #0055aa;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 25px;
            text-decoration: none;
            color: white;
            background-color: #555;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .back-btn:hover {
            background-color: #333;
        }

    </style>
</head>
<body>

    <div class="navbar">
        <h1>Competities</h1>
        <div class="profile">Profiel</div>
    </div>

    <div class="container">

        <a href="/" class="back-btn">← Terug naar Home</a>

        <div class="create-team">
            <a href="/teams/create" class="create-btn">
                + Team Aanmaken
            </a>
        </div>

        <div class="table-header">
            <div>Team naam</div>
            <div>Actie</div>
        </div>

        <div class="team-row">
            <div class="team-name">NAC Breda</div>
            <a href="#" class="view-btn">View</a>
        </div>

        <div class="team-row">
            <div class="team-name">Ajax</div>
            <a href="#" class="view-btn">View</a>
        </div>

        <div class="team-row">
            <div class="team-name">PSV</div>
            <a href="#" class="view-btn">View</a>
        </div>

        <div class="team-row">
            <div class="team-name">Feyenoord</div>
            <a href="#" class="view-btn">View</a>
        </div>

        <div class="team-row">
            <div class="team-name">AZ</div>
            <a href="#" class="view-btn">View</a>
        </div>

    </div>

</body>
</html>
