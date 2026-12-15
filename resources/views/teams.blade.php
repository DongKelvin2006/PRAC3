<x-layouts.base>

    <style>
        .teams-container {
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

    <div class="teams-container">

        <a href="/" class="back-btn">← Terug naar Home</a>

        @auth
            <div class="create-team">
                <a href="/teams/create" class="create-btn">
                    + Team Aanmaken
                </a>
            </div>
        @endauth

        <div class="table-header">
            <div>Team naam</div>
            <div>Actie</div>
        </div>

        @forelse ($teams as $team)
            <div class="team-row">
                <div class="team-name">{{ $team->name }}</div>
                <div>
                    <a href="#" class="view-btn">View</a>

                    <h3>Spelers</h3>
                    @forelse ($team->players as $player)
                        <p>{{ $player->name }}</p>
                    @empty
                        <p>Nog geen spelers.</p>
                    @endforelse

                    @auth
                        <form action="/teams/{{ $team->id }}/players" method="POST">
                            @csrf
                            <input type="text" name="name" placeholder="Spelersnaam" required>
                            <button type="submit">Speler toevoegen</button>

                            @error('name')
                                <p>{{ $message }}</p>
                            @enderror
                        </form>
                    @endauth
                </div>
            </div>
        @empty
            <div class="team-row">
                <div class="team-name">Er zijn nog geen teams toegevoegd.</div>
            </div>
        @endforelse

    </div>

</x-layouts.base>
