<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $roleTitle }} Users Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #15A57B;
            color: white;
        }
        h2, p {
            text-align: center;
            margin: 0;
        }
        .footer {
            position: fixed;
            bottom: 0;
            font-size: 10px;
            text-align: center;
            width: 100%;
        }
    </style>
</head>
<body>
    <h2>{{ strtoupper($roleTitle) }} USERS REPORT</h2>
    <p>Generated on: {{ $date }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Company</th>
                <th>Country</th>
                <th>Website</th>
                <th>Date Joined</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $i => $user)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? 'N/A' }}</td>
                    <td>{{ $user->company_name ?? 'N/A' }}</td>
                    <td>{{ $user->country ?? 'N/A' }}</td>
                    <td>{{ $user->website ?? 'N/A' }}</td>
                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Job Listing Admin | {{ $roleTitle }} Report
    </div>
</body>
</html>
