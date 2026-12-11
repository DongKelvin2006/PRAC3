<x-layouts.base>
<form action="{{route('login')}}" method="POST">
    @csrf
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <label for="email">Email: </label>
    <input type="email" name= "email">
    <br>
    <label for="password">Wachtwoord: </label>
    <input type="password" name="password">
    <br>
    <input type="submit" value="Login">
</form>
</x-layouts.base>
