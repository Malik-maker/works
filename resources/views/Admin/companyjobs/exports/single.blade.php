<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $company->company_name }} - Jobs</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2, h3 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .company-info { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>{{ $company->company_name }}</h2>
    <div class="company-info">
        <p><strong>Email:</strong> {{ $company->email }}</p>
        <p><strong>Phone:</strong> {{ $company->phone }}</p>
        <p><strong>Industry:</strong> {{ $company->industry }}</p>
        <p><strong>Location:</strong> {{ $company->location }}</p>
    </div>

    <h3>Job Listings</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Job Title</th>
                <th>Job Type</th>
                <th>Location</th>
                <th>Salary</th>
                <th>Deadline</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobs as $key => $job)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $job->job_title }}</td>
                    <td>{{ ucfirst($job->job_type) }}</td>
                    <td>{{ $job->location }}</td>
                    <td>{{ $job->salary_range }}</td>
                    <td>{{ $job->deadline }}</td>
                    <td>{{ ucfirst($job->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
