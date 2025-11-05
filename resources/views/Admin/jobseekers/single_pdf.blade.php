<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $jobseeker->name }} - Profile</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        .title { font-size: 20px; margin-bottom: 10px; }
        .section { margin-bottom: 10px; }
        strong { display: inline-block; width: 150px; }
    </style>
</head>
<body>
    <div class="title">Job Seeker Profile</div>
    <div class="section"><strong>Name:</strong> {{ $jobseeker->name }}</div>
    <div class="section"><strong>Email:</strong> {{ $jobseeker->email }}</div>
    <div class="section"><strong>Phone:</strong> {{ $jobseeker->phone }}</div>
    <div class="section"><strong>Gender:</strong> {{ $jobseeker->gender }}</div>
    <div class="section"><strong>Date of Birth:</strong> {{ $jobseeker->date_of_birth }}</div>
    <div class="section"><strong>Nationality:</strong> {{ $jobseeker->nationality }}</div>
    <div class="section"><strong>Location:</strong> {{ $jobseeker->location }}</div>
    <div class="section"><strong>Bio:</strong> {{ $jobseeker->bio ?? 'N/A' }}</div>
</body>
</html>
