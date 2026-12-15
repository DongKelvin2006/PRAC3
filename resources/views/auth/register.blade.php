<x-layouts.base>

    <style>
        .auth-container {
            width: 90%;
            max-width: 450px;
            margin: 60px auto;
            background-color: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        .auth-container h2 {
            color: #003366;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #003366;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        .auth-btn {
            width: 100%;
            background-color: #ffcc00;
            color: black;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .auth-btn:hover {
            background-color: #e6b800;
        }

        .auth-link {
            text-align: center;
            margin-top: 20px;
        }

        .auth-link a {
            color: #003366;
            font-weight: bold;
            text-decoration: none;
        }

        .error-message {
            background-color: #ffe5e5;
            color: #cc0000;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>

    <div class="auth-container">

        <h2>Account aanmaken</h2>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            @if ($errors->any())
                <ul class="error-message" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="form-group">
                <label for="name">Naam</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Wachtwoord</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Wachtwoord herhalen</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="auth-btn">Registreren</button>
        </form>

        <div class="auth-link">
            Heb je al een account? <a href="{{ route('login') }}">Inloggen</a>
        </div>

    </div>

</x-layouts.base>
