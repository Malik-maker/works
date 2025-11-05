<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $employer->company_name }} Profile</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            background-color: #15A57B;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
        }
        .profile-section {
            margin-bottom: 20px;
        }
        .profile-section h3 {
            border-bottom: 2px solid #15A57B;
            padding-bottom: 5px;
            color: #15A57B;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            width: 30%;
            padding: 6px;
        }
        td {
            padding: 6px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: gray;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            max-width: 120px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Employer Profile</h2>
    </div>

    <div class="logo">
        @if($employer->company_logo)
            <img src="{{ public_path('storage/'.$employer->company_logo) }}" alt="Company Logo">
        @else
            <img src="{{ public_path('placeholder.png') }}" alt="No Logo">
        @endif
    </div>

    <div class="profile-section">
        <h3>Company Information</h3>
        <table>
            <tr><th>Company Name:</th><td>{{ $employer->company_name }}</td></tr>
            <tr><th>Industry:</th><td>{{ $employer->industry }}</td></tr>
            <tr><th>Company Role:</th><td>{{ $employer->company_role }}</td></tr>
            <tr><th>Location:</th><td>{{ $employer->location }}</td></tr>
            <tr><th>Country:</th><td>{{ $employer->country }}</td></tr>
            <tr><th>Website:</th><td>{{ $employer->website ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <div class="profile-section">
        <h3>Contact Information</h3>
        <table>
            <tr><th>Contact Person:</th><td>{{ $employer->name }}</td></tr>
            <tr><th>Email:</th><td>{{ $employer->email }}</td></tr>
            <tr><th>Phone:</th><td>{{ $employer->phone }}</td></tr>
        </table>
    </div>

    <div class="profile-section">
        <h3>Registration Details</h3>
        <table>
            <tr><th>Registered On:</th><td>{{ $employer->created_at->format('F d, Y h:i A') }}</td></tr>
            <tr><th>Last Updated:</th><td>{{ $employer->updated_at->format('F d, Y h:i A') }}</td></tr>
        </table>
    </div>

    <div class="footer">
        Generated on {{ now()->format('F d, Y h:i A') }}
    </div>

</body>
</html>
