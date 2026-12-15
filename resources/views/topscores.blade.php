<x-layouts.base>
    <h2>Top 5 topscorers</h2>

    @forelse ($players as $player)
        <p>{{$player->name}} - {{$player->goals}} goals</p>
    @empty
        <p>Er zijn nog geen topscorers.</p>
    @endforelse
</x-layouts.base>
