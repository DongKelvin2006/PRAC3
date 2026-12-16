<x-layouts.base>

    <style>
        .topscorers-container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .topscorers-container h2 {
            color: #003366;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .table-header {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr 1fr;
            background-color: #003366;
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .player-row {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr 1fr;
            align-items: center;
            background-color: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .player-row:hover {
            transform: translateY(-3px);
        }

        .player-name {
            font-size: 18px;
            font-weight: 500;
        }

        .player-team {
            color: #666;
        }

        .player-goals,
        .player-assists {
            font-weight: bold;
            color: #003366;
        }
    </style>

    <div class="topscorers-container">

        <h2>Top 5 topscorers</h2>

        <div class="table-header">
            <div>Speler</div>
            <div>Team</div>
            <div>Goals</div>
            <div>Assists</div>
        </div>

        @forelse ($players as $player)
            <div class="player-row">
                <div class="player-name">
                    {{ $player->name }}
                </div>

                <div class="player-team">
                    {{ $player->team->name ?? 'Geen team' }}
                </div>

                <div class="player-goals">
                    {{ $player->goals }}
                </div>

                <div class="player-assists">
                    {{ $player->assists }}
                </div>
            </div>
        @empty
            <div class="player-row">
                Er zijn nog geen topscorers.
            </div>
        @endforelse

    </div>

</x-layouts.base>
