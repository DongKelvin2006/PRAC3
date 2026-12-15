<x-layouts.base>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Aanmaken</title>

    <style>
        .container2 {
            width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .container2 h1 {
            color: #003366;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .required {
            color: red;
        }

        .btn {
            background-color: #003366;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #0055aa;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: white;
            background-color: #666;
            padding: 10px 15px;
            border-radius: 8px;
        }

        .back-btn:hover {
            background-color: #444;
        }

        .info-box {
            margin-top: 20px;
            padding: 15px;
            background-color: #eef4ff;
            border-left: 5px solid #003366;
            border-radius: 8px;
        }
    </style>
</head>
<body>


    <div class="container2">

        <a href="{{ route('teams.index') }}" class="back-btn">← Terug</a>

        <h1>Team Aanmaken</h1>

        <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>
                    Teamnaam <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="team_name"
                    placeholder="Voer een teamnaam in"
                    value="{{ old('team_name') }}"
                    required>
                @error('team_name')
                    <div class="required">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Teamlogo (optioneel)</label>

                <input
                    type="file"
                    name="team_logo"
                    accept="image/*">
            </div>

            <button type="submit" class="btn">
                Team Aanmaken
            </button>

        </form>

        <div class="info-box">
            <strong>Let op:</strong><br>
            Een coach kan slechts één team beheren.
        </div>

    </div>

</body>
</html>
</x-layouts.base>
