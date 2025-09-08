<!DOCTYPE html>
<html>
<head>
    <title>Pending Users</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #8e9eab, #eef2f3);
            margin: 0;
            padding: 30px;
            
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            animation: fadeIn 1s ease-in-out;
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        th {
            background-color: #4a90e2;
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #d9e8ff;
            transition: background-color 0.3s ease;
        }

        button {
            padding: 8px 16px;
            border: none;
            background-color: #28a745;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        div[style*="color: green"] {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
      
        .button-wrapper {
    height: 100vh; 
    display: flex;
    justify-content: center; 
    align-items: center;     
  }
  .btn-custom {
    background-color: green; 
    color: white;
    padding: 15px 40px;
    font-size: 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.3s ease;
  }
  .btn-custom:hover {
    background-color: #0056b3;
    color: #fff;
  }
    </style>
</head>
<body>
    <h2>Pending User Approvals</h2>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

        @foreach ($pendingUsers as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    {{-- Approve Button --}}
                    <form action="{{ route('admin.approveUser', $user->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit">Approve</button>
                    </form>

                    {{-- Delete Button --}}
                    <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: red;">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <div class="button-wrapper">
  <a href="{{ route('admin.dashboard') }}" class="btn btn-custom">Go to About Page</a>
</div>

</body>

</html>
