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
    <h2>All Records</h2>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

   @foreach ($groupedSubscriptions as $month => $subs)
    <h2>{{ $month }}</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Payment</th>
            <th>Plan</th>
            <th>Duration</th>
            <th>Price</th>

            <th>Date</th>
        </tr>

        @foreach ($subs as $sub)
            <tr>
                <td>{{ $sub->id }}</td>
                <td>{{ $sub->name }}</td>
                <td>{{ $sub->email }}</td>
                <td>{{ $sub->contact }}</td>
                <td>{{ $sub->payment }}</td>
                <td>{{ $sub->plan_name }}</td>
                <td>{{ $sub->duration }} month(s)</td>
                <td>RS {{ number_format($sub->price, 2) }}</td>

                <td>{{ \Carbon\Carbon::parse($sub->created_at)->format('d M Y') }}</td>
            </tr>
        @endforeach
    </table>
    <br><br>
@endforeach
<div class="button-wrapper">
  <a href="{{ route('admin.dashboard') }}" class="btn btn-custom">Go to About Page</a>
</div>
</body>

</html>
