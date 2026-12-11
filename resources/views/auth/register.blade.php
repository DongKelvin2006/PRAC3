<x-layouts.base>
    <form action="{{route('register')}}" method="POST">
    @csrf
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <label for="name">Name: </label>
    <input type="text" name= "name">

    <label for="email">Email: </label>
    <input type="email" name= "email">
    <br>
    <label for="password">Wachtwoord: </label>
    <input type="password" name="password">
    <br>
    <label for="password_confirmation">Wachtwoord herhalen: </label>
    <input type="password" name="password_confirmation">
    <br>
    <input type="submit" value="Registreren">
    </form>
</x-layouts.base>
