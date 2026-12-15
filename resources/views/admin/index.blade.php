<x-layouts.base>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voetbal.NL</title>



    <div class="container">

        <a href="{{ route('admin.editusers') }}" class="card">
            Make User Admin
        </a>

        <a href="/editstats" class="card">
            Edit player stats
        </a>

        <a href="/creatematch" class="card">
            Create match
        </a>

        <a href="/managematch" class="card">
            Manage matches
        </a>

        <a href="{{route('teams.index')}}" class="card">
            Manage Teams
        </a>

    </div>

</body>
</html>
</x-layouts.base>
