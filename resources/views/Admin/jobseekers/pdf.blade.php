<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Job Seekers</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; text-align:left; font-size:12px; }
        th { background:#f0f0f0; }
    </style>
</head>
<body>
    <h3>All Job Seekers</h3>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Nationality</th><th>Location</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobseekers as $i => $j)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $j->name }}</td>
                <td>{{ $j->email }}</td>
                <td>{{ $j->phone }}</td>
                <td>{{ $j->gender }}</td>
                <td>{{ $j->nationality }}</td>
                <td>{{ $j->location }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
