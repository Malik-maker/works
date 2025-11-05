<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employers Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #15A57B; color: #fff; }
        h3 { text-align: center; margin: 0; }
    </style>
</head>
<body>
    <h3>Employer Report - {{ now()->format('Y-m-d') }}</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Company</th>
                <th>Name</th>
                <th>Email</th>
                <th>Industry</th>
                <th>Country</th>
                <th>Phone</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employers as $i => $e)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $e->company_name }}</td>
                    <td>{{ $e->name }}</td>
                    <td>{{ $e->email }}</td>
                    <td>{{ $e->industry }}</td>
                    <td>{{ $e->country }}</td>
                    <td>{{ $e->phone }}</td>
                    <td>{{ $e->created_at->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
