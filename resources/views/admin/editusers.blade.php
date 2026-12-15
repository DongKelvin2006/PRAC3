
<x-layouts.base>

    <style>
        .users-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
        }

        .users-container h1 {
            color: #003366;
            margin-bottom: 25px;
            text-align: center;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .users-table th {
            background-color: #003366;
            color: white;
            padding: 15px;
            text-align: left;
        }

        .users-table td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            color: #333;
        }

        .users-table tr:last-child td {
            border-bottom: none;
        }

        .users-table tr:hover {
            background-color: #f4f6f9;
        }

        .admin-yes {
            color: green;
            font-weight: bold;
        }

        .admin-no {
            color: red;
            font-weight: bold;
        }
    </style>

    <div class="users-container">
        <h1>Users</h1>

        <table class="users-table">
            <thead>
                <tr>
                    <th>User name</th>
                    <th>Admin</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>

                        <td>
                            @if ($user->admin)
                                <span class="admin-yes">Yes</span>
                            @else
                                <span class="admin-no">No</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-layouts.base>
